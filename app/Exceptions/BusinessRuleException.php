<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessRuleException extends Exception
{
    protected string $errorCode;
    protected array $contextData;

    public function __construct(string $errorCode, string $message = '', int $code = 422, array $contextData = [], ?\Throwable $previous = null)
    {
        $this->errorCode = $errorCode;
        $this->contextData = $contextData;
        $message = $message ?: self::defaultMessage($errorCode);

        parent::__construct($message, $code, $previous);
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getContextData(): array
    {
        return $this->contextData;
    }

    public static function defaultMessage(string $errorCode): string
    {
        return match ($errorCode) {
            'VALIDATION_ERROR' => 'Validasi input gagal.',
            'FORBIDDEN' => 'Anda tidak memiliki hak akses untuk tindakan ini.',
            'HAS_CHILD_RECORDS' => 'Tidak dapat dihapus karena masih memiliki data terkait.',
            'ACCOUNT_IN_USE' => 'Akun COA sedang digunakan oleh jurnal, konfigurasi, atau rekening bank.',
            'INACTIVE_ACCOUNT' => 'Akun COA berstatus nonaktif.',
            'INVALID_STATE_TRANSITION' => 'Aksi tidak diizinkan pada status data saat ini.',
            'UNBALANCED_ENTRY' => 'Total debit dan kredit jurnal tidak seimbang (harus balance).',
            'NO_OPEN_PERIOD' => 'Tidak ada periode fiskal yang Terbuka (Open) untuk tanggal tersebut.',
            'PERIOD_LOCKED' => 'Periode fiskal telah dikunci (Locked).',
            'FISCAL_YEAR_OVERLAP' => 'Tahun fiskal tumpang tindih atau terdapat celah waktu.',
            'FISCAL_YEAR_NOT_READY' => 'Pemeriksaan kesiapan (Readiness check) belum terpenuhi.',
            'CANNOT_VOID_SYSTEM_ENTRY' => 'Jurnal penutup (closing) atau pembuka (opening) sistem tidak dapat dibatalkan.',
            'AR_ACCOUNT_NOT_CONFIGURED' => 'Akun Piutang Usaha (AR) belum dikonfigurasi.',
            'AP_ACCOUNT_NOT_CONFIGURED' => 'Akun Utang Usaha (AP) belum dikonfigurasi.',
            'REVENUE_ACCOUNT_NOT_CONFIGURED' => 'Akun Pendapatan belum dikonfigurasi.',
            'RETAINED_EARNINGS_NOT_CONFIGURED' => 'Akun Laba Ditahan belum dikonfigurasi.',
            'PO_NOT_APPROVED' => 'Purchase Order belum disetujui (Approved).',
            'PO_ALREADY_CONVERTED' => 'Purchase Order sudah dikonversi sebelumnya.',
            'QUOTATION_NOT_ACCEPTED' => 'Quotation belum disetujui/diterima.',
            'QUOTATION_ALREADY_CONVERTED' => 'Quotation sudah dikonversi sebelumnya.',
            'BILL_NOT_CONFIRMED' => 'Bill belum dikonfirmasi.',
            'INVOICE_NOT_CONFIRMED' => 'Invoice belum dikonfirmasi.',
            'INVOICE_ALREADY_PAID' => 'Invoice telah lunas.',
            'OVERPAYMENT' => 'Nilai pembayaran melebihi sisa tagihan.',
            'INVALID_PAYMENT_ACCOUNT' => 'Akun pembayaran harus berupa akun Kas atau Bank.',
            'CUSTOMER_HAS_OPEN_TRANSACTIONS' => 'Customer masih memiliki transaksi terbuka.',
            'VENDOR_HAS_OPEN_TRANSACTIONS' => 'Vendor masih memiliki transaksi terbuka.',
            'SELF_APPROVAL_NOT_ALLOWED' => 'Pembuat dokumen (maker) tidak dapat menyetujui dokumen sendiri.',
            'OWNER_PROTECTED' => 'Owner company tidak dapat diubah atau dihapus kecuali melalui transfer ownership.',
            'NO_ACTIVE_COMPANY' => 'Silakan pilih company aktif terlebih dahulu.',
            default => 'Terjadi pelanggaran aturan bisnis finansial.',
        };
    }

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'error_code' => $this->errorCode,
                'message' => $this->getMessage(),
                'context' => $this->contextData,
            ], $this->getCode() ?: 422);
        }

        return back()
            ->withInput()
            ->withErrors(['business_rule' => $this->getMessage()])
            ->with('error', "[{$this->errorCode}] {$this->getMessage()}");
    }
}
