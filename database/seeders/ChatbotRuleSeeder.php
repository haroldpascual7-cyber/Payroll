<?php

namespace Database\Seeders;

use App\Models\ChatbotRule;
use Illuminate\Database\Seeder;

class ChatbotRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            // Payroll Computation - 4 Q&A
            [
                'category' => 'Payroll Computation',
                'question' => 'How is my salary calculated?',
                'answer' => 'Your salary is calculated based on your base salary, regular hours worked, overtime hours, and night differential hours. The formula is: Base Salary + (Regular Hours × Hourly Rate) + Overtime Pay + Night Differential Pay - Total Deductions = Net Salary.',
                'keywords' => ['salary', 'calculate', 'computation', 'how', 'compute'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Payroll Computation',
                'question' => 'How is overtime pay calculated?',
                'answer' => 'Overtime pay is calculated at 125% of your regular hourly rate for hours worked beyond 8 hours per day. The formula is: Overtime Hours × (Hourly Rate × 1.25).',
                'keywords' => ['overtime', 'ot', 'overtime pay', 'calculate overtime'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Payroll Computation',
                'question' => 'What is night differential and how is it computed?',
                'answer' => 'Night differential is an additional pay for work performed between 10:00 PM and 6:00 AM. It is calculated at 110% of your regular hourly rate. Formula: Night Differential Hours × (Hourly Rate × 1.10).',
                'keywords' => ['night differential', 'night shift', 'night pay', 'differential'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Payroll Computation',
                'question' => 'When will I receive my salary?',
                'answer' => 'Payroll is typically processed bi-weekly or monthly depending on your company policy. You can check your payroll slip in the system to see the exact pay period dates and payment status.',
                'keywords' => ['salary', 'payment', 'when', 'payday', 'pay date'],
                'priority' => 8,
                'is_active' => true,
            ],

            // Government Deductions - 4 Q&A
            [
                'category' => 'Government Deductions',
                'question' => 'What is SSS and how much is deducted?',
                'answer' => 'SSS (Social Security System) is a government-mandated contribution for retirement, disability, and death benefits. The deduction amount is based on your monthly salary credit and follows the SSS contribution table. Typically, employees contribute 3.63% of their salary, while employers contribute 8.5%.',
                'keywords' => ['sss', 'social security', 'sss deduction', 'sss contribution'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Government Deductions',
                'question' => 'What is PhilHealth and how is it calculated?',
                'answer' => 'PhilHealth (Philippine Health Insurance Corporation) provides health insurance coverage. The premium is calculated as 3% of your monthly salary, with the employee contributing 1.5% and the employer contributing 1.5%.',
                'keywords' => ['philhealth', 'health insurance', 'philhealth deduction', 'philhealth premium'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Government Deductions',
                'question' => 'What is Pag-IBIG and how much do I contribute?',
                'answer' => 'Pag-IBIG (Home Development Mutual Fund) is a savings program for housing loans. Employees earning above PHP 1,500 contribute PHP 100 monthly, while those earning PHP 1,500 and below contribute PHP 50. Employers match the contribution.',
                'keywords' => ['pagibig', 'pag-ibig', 'housing', 'pagibig deduction', 'hmdf'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Government Deductions',
                'question' => 'How is withholding tax calculated?',
                'answer' => 'Withholding tax (BIR Tax) is calculated based on your taxable income using the BIR tax table. It follows a progressive tax rate system where higher income brackets are taxed at higher rates. The exact amount depends on your salary, deductions, and tax status.',
                'keywords' => ['tax', 'withholding tax', 'bir tax', 'income tax', 'tax deduction'],
                'priority' => 10,
                'is_active' => true,
            ],

            // Attendance & Timekeeping - 4 Q&A
            [
                'category' => 'Attendance & Timekeeping',
                'question' => 'How do I log my daily work hours?',
                'answer' => 'You can log your work hours by going to the Attendance section, selecting the date, and entering your time in and time out. The system will automatically calculate your hours worked, overtime, and night differential if applicable.',
                'keywords' => ['log hours', 'time in', 'time out', 'attendance', 'log work'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Attendance & Timekeeping',
                'question' => 'How do I apply for leave?',
                'answer' => 'To apply for leave, go to the Attendance section, select "Request Leave", choose the leave type (Sick Leave, Vacation Leave, etc.), specify the dates, and submit your request. Your supervisor will review and approve the request.',
                'keywords' => ['leave', 'apply leave', 'leave request', 'vacation', 'sick leave'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Attendance & Timekeeping',
                'question' => 'What happens if I forget to log my time?',
                'answer' => 'If you forget to log your time, contact your HR department or supervisor immediately. They can manually enter your attendance record. It is important to log your time accurately to ensure correct payroll computation.',
                'keywords' => ['forgot', 'forget', 'missed', 'time log', 'attendance error'],
                'priority' => 8,
                'is_active' => true,
            ],
            [
                'category' => 'Attendance & Timekeeping',
                'question' => 'How is attendance tracked?',
                'answer' => 'Attendance is tracked daily through time in and time out logs. The system records your daily hours, calculates regular hours, overtime, and night differential automatically. You can view your attendance history in the Attendance section of your portal.',
                'keywords' => ['attendance', 'tracking', 'timekeeping', 'attendance record', 'history'],
                'priority' => 8,
                'is_active' => true,
            ],

            // System Usage & Help - 4 Q&A
            [
                'category' => 'System Usage & Help',
                'question' => 'How do I view my payroll slip?',
                'answer' => 'To view your payroll slip, log in to your account, go to the Payroll section, and select the pay period you want to view. You can download the payroll slip as a PDF for your records.',
                'keywords' => ['payroll slip', 'payslip', 'view payroll', 'download', 'slip'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'System Usage & Help',
                'question' => 'How do I update my personal information?',
                'answer' => 'To update your personal information, go to your Profile or Account Settings. You can update your contact information, address, and other details. Some information may require HR approval for changes.',
                'keywords' => ['update', 'profile', 'personal information', 'edit', 'change info'],
                'priority' => 8,
                'is_active' => true,
            ],
            [
                'category' => 'System Usage & Help',
                'question' => 'I forgot my password. How do I reset it?',
                'answer' => 'If you forgot your password, click on "Forgot Password" on the login page, enter your email address, and follow the instructions sent to your email to reset your password. If you need further assistance, contact your system administrator.',
                'keywords' => ['password', 'forgot password', 'reset password', 'login', 'forgot'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'System Usage & Help',
                'question' => 'How do I export my payroll reports?',
                'answer' => 'To export payroll reports, go to the Analytics or Reports section, select the date range and report type, then click the Export button. You can choose to export as PDF or Excel format. The file will be downloaded to your device.',
                'keywords' => ['export', 'report', 'download', 'pdf', 'excel', 'analytics'],
                'priority' => 8,
                'is_active' => true,
            ],

            // Admin & Account Management - 4 Q&A
            [
                'category' => 'Admin & Account Management',
                'question' => 'How do I add a new employee?',
                'answer' => 'As an Admin or HR, go to the Employees section, click "Add New Employee", fill in all required information including personal details, position, salary, and government IDs (SSS, PhilHealth, Pag-IBIG, TIN). Save the record to create the employee profile.',
                'keywords' => ['add employee', 'new employee', 'create employee', 'register employee'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Admin & Account Management',
                'question' => 'How do I process payroll for all employees?',
                'answer' => 'To process payroll, go to the Payroll section, select the pay period dates, review employee attendance and hours, then click "Process Payroll". The system will automatically calculate salaries, deductions, and generate payroll slips for all employees.',
                'keywords' => ['process payroll', 'generate payroll', 'payroll processing', 'run payroll'],
                'priority' => 10,
                'is_active' => true,
            ],
            [
                'category' => 'Admin & Account Management',
                'question' => 'How do I create a backup of payroll data?',
                'answer' => 'To create a backup, go to the Backup section, click "Create Backup", choose backup type (Full or Partial), add a description, and click "Backup Now". The system will create a backup file that you can download or restore later.',
                'keywords' => ['backup', 'create backup', 'data backup', 'backup system'],
                'priority' => 8,
                'is_active' => true,
            ],
            [
                'category' => 'Admin & Account Management',
                'question' => 'How do I manage user roles and permissions?',
                'answer' => 'User roles (Admin, HR, Employee) are assigned when creating or editing user accounts. Admins have full access, HR can manage employees and payroll, and Employees can view their own information. Go to Users section to manage roles.',
                'keywords' => ['role', 'permission', 'access', 'user role', 'admin', 'hr'],
                'priority' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($rules as $rule) {
            ChatbotRule::create($rule);
        }
    }
}
