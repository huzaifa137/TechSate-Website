<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'client_name',
        'client_company',
        'client_address',
        'payment_for',
        'amount_numeric',
        'amount',
        'currency',
        'amount_in_words',
        'payment_method',
        'cheque_number',
        'balance',
        'payment_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Generate receipt number automatically
    public static function generateReceiptNumber()
    {
        $lastReceipt = self::orderBy('id', 'desc')->first();
        
        if ($lastReceipt) {
            $lastNumber = intval($lastReceipt->receipt_number);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        
        return $newNumber;
    }
    
    // Convert number to words
    public static function convertNumberToWords($number)
    {
        $number = (int)$number;
        
        $words = array(
            0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 
            5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 
            14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 
            18 => 'Eighteen', 19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 
            40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 
            80 => 'Eighty', 90 => 'Ninety'
        );
        
        if ($number < 21) {
            return $words[$number];
        }
        
        if ($number < 100) {
            $tens = floor($number / 10) * 10;
            $units = $number % 10;
            return $words[$tens] . ($units ? ' ' . $words[$units] : '');
        }
        
        if ($number < 1000) {
            $hundreds = floor($number / 100);
            $remainder = $number % 100;
            return $words[$hundreds] . ' Hundred' . ($remainder ? ' ' . self::convertNumberToWords($remainder) : '');
        }
        
        if ($number < 1000000) {
            $thousands = floor($number / 1000);
            $remainder = $number % 1000;
            return self::convertNumberToWords($thousands) . ' Thousand' . ($remainder ? ' ' . self::convertNumberToWords($remainder) : '');
        }
        
        if ($number < 1000000000) {
            $millions = floor($number / 1000000);
            $remainder = $number % 1000000;
            return self::convertNumberToWords($millions) . ' Million' . ($remainder ? ' ' . self::convertNumberToWords($remainder) : '');
        }
        
        return (string)$number;
    }
}