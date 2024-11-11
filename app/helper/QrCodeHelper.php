<?php
namespace App\Helper;

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Zxing\QrReader;


class QrCodeHelper
{
    private $qrCode, $logo, $label;
    public function __construct($content = '', $label = '', $logo = '', $size = 300)
    {
        // Create QR code
        $this->qrCode = new QrCode(
            data: $content,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Low,
            size: $size,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            foregroundColor: new Color(0, 0, 0),
            backgroundColor: new Color(255, 255, 255)
        );

        $this->label = new Label(
            text: $label,
            textColor: new Color(0, 255, 0),
        );

        $this->logo = new Logo(
            path: WEB_ROOT . $logo,
            resizeToWidth: 50,
            punchoutBackground: true
        );
    }
    public function getSVG()
    {
        $writer = new SvgWriter();
        $qrCode = $this->qrCode;
        return $writer->write($qrCode, $this->logo, $this->label)->getString();
    }
    public function getPNG()
    {
        $writer = new PngWriter();
        $qrCode = $this->qrCode;
        return $writer->write($qrCode, $this->logo, $this->label)->getString();
    }
    public function scan($path)
    {
        try {
            $qrcode = new QrReader($path);
            $text = $qrcode->text(); 

            return $text ? $text : false;
        } catch (\Exception $e) {
            return false;
        }
    }
    public function save($filename, $format = 'svg')
    {
        if ($format === 'png') {
            $qrData = $this->getPNG();
            header('Content-Type: image/png');
            header('Content-Disposition: attachment; filename="' . $filename . '.png"');
        } else {
            // Default to SVG
            $qrData = $this->getSVG();
            header('Content-Type: image/svg+xml');
            header('Content-Disposition: attachment; filename="' . $filename . '.svg"');
        }

        echo $qrData;
        exit;
    }
}