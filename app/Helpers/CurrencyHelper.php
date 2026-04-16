<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Basic INR formatting with ₹ symbol
     */
    public static function formatINR($amount, $withSymbol = true)
    {
        $amount = (float)$amount;
        $decimal = number_format($amount, 2, '.', '');
        $parts = explode('.', $decimal);
        $whole = $parts[0];
        $fraction = $parts[1];
        
        // Indian format placement
        $lastThree = substr($whole, -3);
        $otherNumbers = substr($whole, 0, -3);
        if ($otherNumbers != '') {
            $lastThree = ',' . $lastThree;
        }
        $formattedWhole = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $otherNumbers) . $lastThree;
        
        $result = $formattedWhole . '.' . $fraction;
        return $withSymbol ? '₹' . $result : $result;
    }
    
    /**
     * Indian numbering (Lakhs, Crores) - Alias for formatINR with symbol
     */
    public static function formatINRIndian($amount)
    {
        return self::formatINR($amount, true);
    }
    
    /**
     * Short format (K, L, Cr)
     */
    public static function formatINRShort($amount)
    {
        $amount = (float)$amount;
        $symbol = '₹';
        
        if ($amount >= 10000000) { // 1 Crore
            return $symbol . number_format($amount / 10000000, 2) . ' Cr';
        }
        if ($amount >= 100000) { // 1 Lakh
            return $symbol . number_format($amount / 100000, 2) . ' L';
        }
        if ($amount >= 1000) {
            return $symbol . number_format($amount / 1000, 1) . ' K';
        }
        
        return $symbol . number_format($amount, 2);
    }

    /**
     * Future multi-currency conversion (Mock for now)
     */
    public static function toINR($amount, $fromCurrency = 'USD')
    {
        if ($fromCurrency === 'INR') return $amount;
        
        // Default conversion rate (e.g., 1 USD = 83 INR)
        $rate = 83.00; 
        return $amount * $rate;
    }
}
