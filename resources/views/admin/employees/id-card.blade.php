<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $employee->employee_number }} · Employee ID</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #f1f3f9; color: #172033; font-family: Arial, sans-serif; }
        .toolbar { display: flex; justify-content: center; gap: 12px; padding: 28px 16px; }
        .toolbar button, .toolbar a { border: 0; border-radius: 10px; padding: 11px 16px; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .print { background: #6d42df; color: #fff; }
        .back { background: #fff; color: #475569; }
        .stage { display: grid; place-items: center; padding: 14px; }
        .card { position: relative; display: grid; grid-template-columns: 33mm 1fr; width: 85.6mm; height: 54mm; overflow: hidden; border-radius: 4mm; background: #fff; box-shadow: 0 16px 44px rgba(30, 41, 59, .16); }
        .portrait-side { position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3mm; overflow: hidden; background: linear-gradient(150deg, #7447e8 0%, #4b2cb5 100%); color: #fff; }
        .portrait-side::after { position: absolute; right: -17mm; bottom: -25mm; width: 48mm; height: 48mm; border: 1px solid rgba(255,255,255,.22); border-radius: 50%; content: ''; }
        .portrait { z-index: 1; display: grid; width: 21mm; height: 21mm; place-items: center; overflow: hidden; border: 1mm solid rgba(255,255,255,.88); border-radius: 50%; background: #e9e2ff; color: #5b35c7; font-size: 17pt; font-weight: 700; }
        .portrait img { width: 100%; height: 100%; object-fit: cover; }
        .company-mark { z-index: 1; max-width: 29mm; text-align: center; font-size: 8pt; font-weight: 700; letter-spacing: .04em; line-height: 1.2; }
        .details { display: flex; flex-direction: column; justify-content: center; padding: 4mm 4.5mm; }
        .eyebrow { color: #7b8495; font-size: 6pt; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .name { margin-top: 1.6mm; font-size: 11pt; font-weight: 700; line-height: 1.15; }
        .position { margin-top: 1mm; color: #657084; font-size: 7pt; }
        .employee-id { margin-top: 3.5mm; color: #6037cd; font-size: 8pt; font-weight: 700; letter-spacing: .08em; }
        .rule { height: 1px; margin: 2.6mm 0; background: #e8eaf0; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 2mm; }
        .label { color: #8790a0; font-size: 5.5pt; text-transform: uppercase; letter-spacing: .08em; }
        .value { margin-top: .7mm; font-size: 6.5pt; font-weight: 700; }
        .status { position: absolute; top: 4mm; right: 4mm; border-radius: 20px; background: #eaf8f0; padding: 1.2mm 2mm; color: #167347; font-size: 5pt; font-weight: 700; text-transform: uppercase; }
        .footer { position: absolute; right: 4.5mm; bottom: 2mm; color: #a0a7b4; font-size: 4.5pt; }
        @page { size: 85.6mm 54mm; margin: 0; }
        @media print {
            body { min-height: 0; background: #fff; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .toolbar { display: none; }
            .stage { display: block; padding: 0; }
            .card { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="toolbar"><a class="back" href="{{ route('employees.show', $employee) }}">Back to profile</a><button class="print" onclick="window.print()">Print / Save as PDF</button></div>
    <main class="stage">
        <article class="card" aria-label="Employee identification card">
            <div class="portrait-side"><div class="portrait">@if($employee->profile_image)<img src="{{ Storage::disk('public')->url($employee->profile_image) }}" alt="">@else{{ strtoupper(substr($employee->first_name, 0, 1).substr($employee->last_name, 0, 1)) }}@endif</div><div class="company-mark">{{ $companyName }}</div></div>
            <div class="details"><span class="eyebrow">Employee identification</span><div class="name">{{ $employee->first_name }} {{ $employee->last_name }}</div><div class="position">{{ $employee->position->position_name }} · {{ $employee->department->department_name }}</div><div class="employee-id">{{ $employee->employee_number }}</div><div class="rule"></div><div class="meta"><div><div class="label">Email</div><div class="value">{{ $employee->email }}</div></div><div><div class="label">Since</div><div class="value">{{ $employee->hire_date->format('M Y') }}</div></div></div><span class="status">{{ str_replace('_', ' ', $employee->employment_status) }}</span><span class="footer">{{ $companyName }} · {{ now()->year }}</span></div>
        </article>
    </main>
</body>
</html>
