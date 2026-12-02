<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Str;
use RuntimeException;

class DocumentTextExtractor
{
    /**
     * Đường dẫn công cụ OCR và Poppler trên máy Windows.
     */
    private const TESSERACT_PATH =
        'C:\\Program Files\\Tesseract-OCR\\tesseract.exe';

    private const PDFTOPPM_PATH =
        'C:\\Tools\\poppler-26.09.0\\Library\\bin\\pdftoppm.exe';

    private const PDFTOTEXT_PATH =
        'C:\\Tools\\poppler-26.09.0\\Library\\bin\\pdftotext.exe';

    private const PDFINFO_PATH =
        'C:\\Tools\\poppler-26.09.0\\Library\\bin\\pdfinfo.exe';

    /**
     * Giới hạn số trang PDF được OCR trong một lần xử lý.
     */
    private const MAX_PDF_PAGES = 300;

    /**
     * Độ phân giải khi chuyển PDF scan thành ảnh.
     */
    private const OCR_DPI = 200;

    /**
     * Trích xuất nội dung theo định dạng tài liệu.
     */
    public function extract(string $filePath, string $extension): string
    {
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw new RuntimeException(
                'Không tìm thấy tệp tài liệu.'
            );
        }

        $extension = strtolower($extension);

        $content = match ($extension) {
            'pdf' => $this->extractPdf($filePath),
            'jpg', 'jpeg', 'png' => $this->extractImage($filePath),
            'docx' => $this->extractDocx($filePath),
            'doc' => throw new RuntimeException(
                'Định dạng DOC cũ chưa được hỗ trợ trực tiếp. Vui lòng chuyển tài liệu sang DOCX.'
            ),
            default => throw new RuntimeException(
                'Định dạng tài liệu không được hỗ trợ trích xuất.'
            ),
        };

        $content = $this->normalizeText($content);

        if ($content === '') {
            throw new RuntimeException(
                'Không trích xuất được nội dung văn bản từ tài liệu.'
            );
        }

        return $content;
    }


    /**
     * Lấy tổng số trang của PDF.
     */
    public function getPdfPageCount(string $filePath): int
    {
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw new RuntimeException('Không tìm thấy tệp PDF.');
        }

        $pdfInfo = $this->runProcess([
            self::PDFINFO_PATH,
            $filePath,
        ]);

        if (!preg_match('/^Pages:\s*(\d+)/mi', $pdfInfo, $matches)) {
            throw new RuntimeException(
                'Không xác định được số trang của tài liệu PDF.'
            );
        }

        $totalPages = (int) $matches[1];

        if ($totalPages < 1 || $totalPages > self::MAX_PDF_PAGES) {
            throw new RuntimeException(
                'Số trang PDF không hợp lệ hoặc vượt quá giới hạn '
                . self::MAX_PDF_PAGES . ' trang.'
            );
        }

        return $totalPages;
    }

    /**
     * Thử lấy nội dung PDF có sẵn, không cần OCR.
     * Trả về null nếu PDF không có lớp văn bản đọc được.
     */
    public function extractPdfTextLayer(string $filePath): ?string
    {
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw new RuntimeException('Không tìm thấy tệp PDF.');
        }

        $textFile = tempnam(sys_get_temp_dir(), 'pdf_text_');

        if ($textFile === false) {
            throw new RuntimeException(
                'Không thể tạo tệp tạm để xử lý PDF.'
            );
        }

        try {
            unlink($textFile);

            $this->runProcess([
                self::PDFTOTEXT_PATH,
                '-layout',
                '-enc',
                'UTF-8',
                $filePath,
                $textFile,
            ]);

            $content = file_get_contents($textFile);

            if (
                $content !== false
                && $this->hasReadableText($content)
            ) {
                return $this->normalizeText($content);
            }

            return null;
        } finally {
            if (file_exists($textFile)) {
                unlink($textFile);
            }
        }
    }

    /**
     * OCR một khoảng trang PDF.
     *
     * Ví dụ: từ trang 1 đến trang 10.
     */
    public function extractPdfPageRange(
        string $filePath,
        int $startPage,
        int $endPage
    ): string {
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw new RuntimeException('Không tìm thấy tệp PDF.');
        }

        $totalPages = $this->getPdfPageCount($filePath);

        if (
            $startPage < 1
            || $endPage < $startPage
            || $endPage > $totalPages
        ) {
            throw new RuntimeException(
                'Khoảng trang PDF cần OCR không hợp lệ.'
            );
        }

        $tempDirectory = storage_path('app/temp/ocr');

        if (
            !is_dir($tempDirectory)
            && !mkdir($tempDirectory, 0755, true)
            && !is_dir($tempDirectory)
        ) {
            throw new RuntimeException(
                'Không thể tạo thư mục tạm để xử lý OCR.'
            );
        }

        $prefix = $tempDirectory
            . DIRECTORY_SEPARATOR
            . Str::uuid();

        $contents = [];

        try {
            for ($page = $startPage; $page <= $endPage; $page++) {
                $pagePrefix = $prefix . '_page_' . $page;
                $imagePath = $pagePrefix . '.jpg';

                try {
                    $this->runProcess([
                        self::PDFTOPPM_PATH,
                        '-f',
                        (string) $page,
                        '-l',
                        (string) $page,
                        '-r',
                        (string) self::OCR_DPI,
                        '-jpeg',
                        '-singlefile',
                        $filePath,
                        $pagePrefix,
                    ]);

                    if (!file_exists($imagePath)) {
                        throw new RuntimeException(
                            'Không thể chuyển trang '
                            . $page
                            . ' thành hình ảnh.'
                        );
                    }

                    $pageContent = $this->extractImage($imagePath);

                    if (trim($pageContent) !== '') {
                        $contents[] = '--- Trang '
                            . $page
                            . " ---\n"
                            . $pageContent;
                    }
                } finally {
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
            }
        } finally {
            foreach (
                glob($prefix . '_page_*.jpg') ?: []
                as $image
            ) {
                if (file_exists($image)) {
                    unlink($image);
                }
            }
        }

        return $this->normalizeText(
            implode("\n\n", $contents)
        );
    }

    /**
     * Trích xuất PDF có văn bản và PDF scan.
     *
     * Ưu tiên Poppler pdftotext.
     * Nếu không có lớp văn bản thì chuyển sang OCR từng trang.
     */
    private function extractPdf(string $filePath): string
    {
        // Bước 1: Thử trích xuất lớp văn bản có sẵn bằng pdftotext.
        $textFile = tempnam(sys_get_temp_dir(), 'pdf_text_');

        if ($textFile === false) {
            throw new RuntimeException(
                'Không thể tạo tệp tạm để xử lý PDF.'
            );
        }

        try {
            // Xóa tệp tạm để Poppler tạo tệp kết quả.
            unlink($textFile);

            $this->runProcess([
                self::PDFTOTEXT_PATH,
                '-layout',
                '-enc',
                'UTF-8',
                $filePath,
                $textFile,
            ]);

            $content = file_get_contents($textFile);

            if (
                $content !== false
                && $this->hasReadableText($content)
            ) {
                return $content;
            }
        } catch (\Throwable $exception) {
            // Nếu không đọc được lớp văn bản thì thử OCR.
        } finally {
            if (file_exists($textFile)) {
                unlink($textFile);
            }
        }

        // Bước 2: Nếu PDF scan, OCR lần lượt từng trang.
        return $this->ocrPdf($filePath);
    }

    /**
     * OCR hình ảnh JPG, JPEG và PNG.
     */
    private function extractImage(string $filePath): string
    {
        return $this->runProcess([
            self::TESSERACT_PATH,
            $filePath,
            'stdout',
            '-l',
            'vie+eng',
            '--psm',
            '3',
        ]);
    }

    /**
     * OCR từng trang PDF scan để hạn chế sử dụng RAM.
     */
    private function ocrPdf(string $filePath): string
    {
        $tempDirectory = storage_path('app/temp/ocr');

        if (
            !is_dir($tempDirectory)
            && !mkdir($tempDirectory, 0755, true)
            && !is_dir($tempDirectory)
        ) {
            throw new RuntimeException(
                'Không thể tạo thư mục tạm để xử lý OCR.'
            );
        }

        $prefix = $tempDirectory
            . DIRECTORY_SEPARATOR
            . Str::uuid();

        // Lấy số trang PDF bằng pdfinfo.
        $pdfInfo = $this->runProcess([
            self::PDFINFO_PATH,
            $filePath,
        ]);

        if (!preg_match('/^Pages:\s*(\d+)/mi', $pdfInfo, $matches)) {
            throw new RuntimeException(
                'Không xác định được số trang của tài liệu PDF.'
            );
        }

        $totalPages = (int) $matches[1];

        if ($totalPages < 1) {
            throw new RuntimeException(
                'Tài liệu PDF không có trang hợp lệ.'
            );
        }

        if ($totalPages > self::MAX_PDF_PAGES) {
            throw new RuntimeException(
                'Tài liệu PDF có ' . $totalPages
                . ' trang, vượt quá giới hạn '
                . self::MAX_PDF_PAGES
                . ' trang OCR mỗi lần xử lý.'
            );
        }

        $contents = [];

        try {
            // Xử lý từng trang thay vì chuyển toàn bộ PDF thành ảnh.
            for ($page = 1; $page <= $totalPages; $page++) {
                $pagePrefix = $prefix . '_page_' . $page;

                $imagePath = $pagePrefix . '.jpg';

                try {
                    // Chuyển riêng trang hiện tại thành ảnh JPEG.
                    $this->runProcess([
                        self::PDFTOPPM_PATH,
                        '-f',
                        (string) $page,
                        '-l',
                        (string) $page,
                        '-r',
                        (string) self::OCR_DPI,
                        '-jpeg',
                        '-singlefile',
                        $filePath,
                        $pagePrefix,
                    ]);

                    if (!file_exists($imagePath)) {
                        throw new RuntimeException(
                            'Không thể chuyển trang '
                            . $page
                            . ' của PDF thành hình ảnh.'
                        );
                    }

                    // OCR trang hiện tại.
                    $pageContent = $this->extractImage($imagePath);

                    if (trim($pageContent) !== '') {
                        $contents[] = '--- Trang '
                            . $page
                            . " ---\n"
                            . $pageContent;
                    }
                } finally {
                    // Xóa ảnh ngay sau khi OCR xong trang hiện tại.
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
            }
        } finally {
            // Dọn dẹp các ảnh tạm còn sót lại nếu có lỗi.
            foreach (
                glob($prefix . '_page_*.jpg') ?: []
                as $image
            ) {
                if (file_exists($image)) {
                    unlink($image);
                }
            }
        }

        return implode("\n\n", $contents);
    }

    /**
     * Đọc nội dung tài liệu Word DOCX.
     */
    private function extractDocx(string $filePath): string
    {
        $phpWord = IOFactory::load($filePath);

        $contents = [];

        foreach ($phpWord->getSections() as $section) {
            $contents[] = $this->collectWordText(
                $section->getElements()
            );
        }

        return implode("\n", $contents);
    }

    /**
     * Thu thập nội dung từ các thành phần của tài liệu Word.
     */
    private function collectWordText(iterable $elements): string
    {
        $contents = [];

        foreach ($elements as $element) {
            // Thành phần văn bản.
            if (method_exists($element, 'getText')) {
                $text = $element->getText();

                if (is_string($text) && trim($text) !== '') {
                    $contents[] = $text;
                }
            }

            // TextRun và các thành phần chứa phần tử con.
            if (method_exists($element, 'getElements')) {
                $children = $element->getElements();

                if (is_iterable($children)) {
                    $contents[] = $this->collectWordText($children);
                }
            }

            // Bảng trong Word.
            if (method_exists($element, 'getRows')) {
                $rows = $element->getRows();

                foreach ($rows as $row) {
                    if (method_exists($row, 'getCells')) {
                        foreach ($row->getCells() as $cell) {
                            if (method_exists($cell, 'getElements')) {
                                $contents[] = $this->collectWordText(
                                    $cell->getElements()
                                );
                            }
                        }
                    }
                }
            }
        }

        return implode("\n", array_filter($contents));
    }

    /**
     * Chạy chương trình bên ngoài và lấy kết quả.
     */
    private function runProcess(array $command): string
    {
        $executable = $command[0];

        if (!file_exists($executable)) {
            throw new RuntimeException(
                'Không tìm thấy công cụ: ' . $executable
            );
        }

        $process = proc_open(
            $command,
            [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ],
            $pipes
        );

        if (!is_resource($process)) {
            throw new RuntimeException(
                'Không thể khởi chạy công cụ xử lý tài liệu.'
            );
        }

        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);

        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            throw new RuntimeException(
                trim($error ?: 'Công cụ xử lý tài liệu gặp lỗi.')
            );
        }

        return $output !== false ? $output : '';
    }

    /**
     * Kiểm tra văn bản có đủ nội dung để xem là đã trích xuất được.
     */
    private function hasReadableText(?string $content): bool
    {
        if ($content === null) {
            return false;
        }

        $text = preg_replace('/\s+/u', '', $content);

        return mb_strlen($text ?? '') >= 30;
    }

    /**
     * Chuẩn hóa nội dung trước khi lưu vào database.
     */
    private function normalizeText(string $content): string
    {
        $content = str_replace("\r\n", "\n", $content);
        $content = str_replace("\r", "\n", $content);

        $content = preg_replace('/[ \t]+/u', ' ', $content);
        $content = preg_replace('/\n{3,}/u', "\n\n", $content);

        return trim($content ?? '');
    }
}
