<?php

declare(strict_types=1);

class CalculatorTools
{
    public static function calculateEmi(
        float $principal,
        float $annualInterestRate,
        int $tenureMonths
    ): array {

        if ($principal <= 0 || $annualInterestRate < 0 || $tenureMonths <= 0) {
            throw new InvalidArgumentException("Invalid loan details.");
        }

        $monthlyRate = $annualInterestRate / 12 / 100;

        if ($monthlyRate == 0) {
            $emi = $principal / $tenureMonths;
        } else {
            $factor = pow(1 + $monthlyRate, $tenureMonths);

            $emi = $principal * $monthlyRate * $factor / ($factor - 1);
        }

        $totalPayment = $emi * $tenureMonths;

        return [
            "monthly_emi" => round($emi, 2),
            "total_payment" => round($totalPayment, 2),
            "total_interest" => round($totalPayment - $principal, 2)
        ];
    }

    public static function calculatePercentage(
        float $amount,
        float $percentage
    ): array {

        if ($amount < 0 || $percentage < 0) {
            throw new InvalidArgumentException("Values cannot be negative.");
        }

        return [
            "amount" => $amount,
            "percentage" => $percentage,
            "result" => round(($amount * $percentage) / 100, 2)
        ];
    }

    public static function calculateAge(string $dateOfBirth): array
    {
        $dob = DateTime::createFromFormat('!Y-m-d', $dateOfBirth);

        if (!$dob || $dob->format('Y-m-d') !== $dateOfBirth) {
            throw new InvalidArgumentException(
                "Date must be in YYYY-MM-DD format."
            );
        }

        $today = new DateTimeImmutable('today');

        if ($dob > $today) {
            throw new InvalidArgumentException(
                "Date of birth cannot be in the future."
            );
        }

        $age = $dob->diff($today);

        return [
            "years" => $age->y,
            "months" => $age->m,
            "days" => $age->d
        ];
    }
}