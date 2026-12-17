<?php

namespace Database\Seeders;

use App\Models\KPI;
use App\Models\KPICategory;
use Illuminate\Database\Seeder;

class EthiopianBankKpiSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            'Deposit Mobilization' => 'Deposit growth and mobilization KPIs',
            'Foreign Currency (FX)' => 'FX generation and foreign currency performance',
            'Lending & Credit' => 'Loan disbursement, collection and credit quality',
            'Digital Banking' => 'Digital channels and subscription KPIs',
            'Customer Acquisition & Accounts' => 'Account opening and customer growth',
            'Customer Service & Quality' => 'Service quality and customer experience',
            'Profitability & Financial' => 'Income and profitability KPIs',
            'Risk & Compliance' => 'Risk, NPL and compliance KPIs',
        ];

        $catIds = [];
        foreach ($cats as $name => $desc) {
            $cat = KPICategory::firstOrCreate(['name' => $name], ['description' => $desc]);
            $catIds[$name] = $cat->id;
        }

        $kpis = [
            ['Deposit Mobilization', 'Total Deposit Mobilization', 'ETB', 'sum'],
            ['Deposit Mobilization', 'New Deposit Mobilization', 'ETB', 'sum'],
            ['Deposit Mobilization', 'CASA Deposit Mobilization', 'ETB', 'sum'],
            ['Deposit Mobilization', 'Saving Deposit Mobilization', 'ETB', 'sum'],
            ['Deposit Mobilization', 'Time/Fixed Deposit Mobilization', 'ETB', 'sum'],
            ['Deposit Mobilization', 'Current Account Deposit Mobilization', 'ETB', 'sum'],
            ['Foreign Currency (FX)', 'Total FX Generation', 'USD', 'sum'],
            ['Foreign Currency (FX)', 'Export FCY Generation', 'USD', 'sum'],
            ['Foreign Currency (FX)', 'Remittance FCY Generation', 'USD', 'sum'],
            ['Foreign Currency (FX)', 'Other FCY Inflow', 'USD', 'sum'],
            ['Foreign Currency (FX)', 'FX Utilization (Import/LC)', 'USD', 'sum'],
            ['Lending & Credit', 'Loan Disbursement', 'ETB', 'sum'],
            ['Lending & Credit', 'Loan Collection / Recovery', 'ETB', 'sum'],
            ['Lending & Credit', 'New Loan Customers', 'Count', 'count'],
            ['Lending & Credit', 'NPL Ratio', '%', 'percentage'],
            ['Lending & Credit', 'PAR (Portfolio at Risk) Ratio', '%', 'percentage'],
            ['Digital Banking', 'Mobile Banking New Subscribers', 'Count', 'count'],
            ['Digital Banking', 'Internet Banking New Subscribers', 'Count', 'count'],
            ['Digital Banking', 'Active Mobile Banking Users', 'Count', 'count'],
            ['Digital Banking', 'Active Internet Banking Users', 'Count', 'count'],
            ['Digital Banking', 'Digital Transaction Volume', 'ETB', 'sum'],
            ['Digital Banking', 'Digital Transaction Count', 'Count', 'count'],
            ['Digital Banking', 'Debit Card Issuance', 'Count', 'count'],
            ['Digital Banking', 'POS Merchant Acquisition', 'Count', 'count'],
            ['Digital Banking', 'QR Payment Merchant Onboarding', 'Count', 'count'],
            ['Customer Acquisition & Accounts', 'New Account Opening (Total)', 'Count', 'count'],
            ['Customer Acquisition & Accounts', 'New Saving Accounts Opened', 'Count', 'count'],
            ['Customer Acquisition & Accounts', 'New Current Accounts Opened', 'Count', 'count'],
            ['Customer Acquisition & Accounts', 'New Diaspora Accounts Opened', 'Count', 'count'],
            ['Customer Acquisition & Accounts', 'New Customer Acquisition', 'Count', 'count'],
            ['Customer Service & Quality', 'Customer Complaint Resolution Rate', '%', 'percentage'],
            ['Customer Service & Quality', 'Average Service Turnaround Time', 'Minutes', 'average'],
            ['Customer Service & Quality', 'Customer Satisfaction Score', '%', 'percentage'],
            ['Profitability & Financial', 'Fee and Commission Income', 'ETB', 'sum'],
            ['Profitability & Financial', 'Interest Income', 'ETB', 'sum'],
            ['Profitability & Financial', 'Total Income', 'ETB', 'sum'],
            ['Risk & Compliance', 'Audit/Compliance Findings Closed', 'Count', 'count'],
            ['Risk & Compliance', 'KYC/AML Compliance Rate', '%', 'percentage'],
        ];

        foreach ($kpis as [$cat, $name, $unit, $method]) {
            KPI::firstOrCreate(
                ['name' => $name],
                [
                    'category_id' => $catIds[$cat],
                    'unit' => $unit,
                    'calculation_method' => $method,
                ]
            );
        }
    }
}
