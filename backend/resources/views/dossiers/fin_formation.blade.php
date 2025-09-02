<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>شهادة نهاية التكوين - {{ $dossier->student->lastname }} {{ $dossier->student->firstname }}</title>
    <link rel="icon" href="{{ asset('logo/car.png') }}" type="image/x-icon">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; margin: 0; direction: rtl; font-size: 12pt; }
        .container { width: 90%; margin: 0 auto; text-align: right; box-sizing: border-box; }
        h1 { text-align: center; margin-bottom: 20px; font-size: 18pt; font-weight: bold; }
        .header { text-align: center; margin-bottom: 30px; }
        .info-section p { margin: 5px 0; display: block; }
        .info-section span { display: inline-block; width: 100%; text-align: right; }
        .statement { text-align: justify; margin-bottom: 20px; font-size: 12pt; }
        .signature { text-align: center; margin-top: 30px; font-size: 14pt; font-weight: bold; }
        @media print { body { margin: 0; padding: 0; font-size: 12pt; } .container { width: 100%; margin: 0; } .print-button, .date-input { display: none; } .info-section p { margin: 3px 0; } .statement { font-size: 12pt; } .signature { font-size: 14pt; } }
    </style>
</head>
<body>
<div class="container">
        <h1 class="header">شهادة نهاية التكوين</h1>

        <div class="info-section">
            <p><span>مؤسسة تعليم السياقة  :  {{ optional($autoEcole)->a_nom ?? optional($autoEcole)->nom ?? '' }}</span></p>
            <p><span>رقم الرخصة : {{ optional($autoEcole)->numero_agrement ?? '' }}</span></p>
            <p><span>رقم القيد في السجل الوطني الخاص بمؤسسات تعليم السياقة : {{ optional($autoEcole)->numero_agrement ?? '' }}</span></p>
            <p><span>رقم القيد في سجل الضريبة المهنية : {{ optional($autoEcole)->patente ?? '' }}</span></p>
            <p><span>العنوان : {{ optional($autoEcole)->a_address ?? optional($autoEcole)->address ?? '' }}</span></p>
            <p><span>الهاتف : {{ optional($autoEcole)->tel ?? '' }}</span></p>
            <p><span>البريد الإلكتروني : {{ optional($autoEcole)->email ?? '' }}</span></p>
            <p><span>الممثل القانوني للمؤسسة</span></p>
            <p><span>الاسم الشخصي : {{ optional($autoEcole)->a_rep_firstname ?? optional($autoEcole)->rep_firstname ?? '' }}</span></p>
            <p><span>الاسم العائلي : {{ optional($autoEcole)->a_rep_lastname ?? optional($autoEcole)->rep_lastname ?? '' }}</span></p>
            <p><span>العنوان : {{ optional($autoEcole)->a_rep_address ?? optional($autoEcole)->rep_address ?? '' }}</span></p>
            <p><span>رقم الهاتف : {{ optional($autoEcole)->rep_phone ?? '' }}</span></p>
        </div>

        <div class="statement">
            <p>أشهد أن:</p>
            <p>السيد(ة): {{ $dossier->student->lastname_ar ?? $dossier->student->a_lastname ?? '' }} {{ $dossier->student->firstname_ar ?? $dossier->student->a_firstname ?? '' }}</p>
            <p>الحامل (ة) للبطاقة الوطنية للتعريف رقم: {{ $dossier->student->cin }}</p>
            <p>الرقم الممنوح من طرف الإدارة web ref: {{ optional($autoEcole)->numero_agrement ?? '' }}-{{ $dossier->student->cin }}-{{ $dossier->ref }}</p>
            <p>بناء على عقد التكوين الموقع بين الطرفين بتاريخ: <span id="contractDatePlaceholder">..........................................................................................................</span></p>
            <p>لقى (ة) بهذه المؤسسة دروسا نظرية وتطبيقية في تعليم سياقة المركبات من صنف "{{ $dossier->category }}"، بما مجموعه: {{ $hours }} ساعة بالنسبة للتكوين النظري و {{ $hours }} ساعة بالنسبة للتكوين التطبيقي طبقا للبرنامج الوطني لتعليم السياقة.</p>
            <p>وقد أشرف على التكوين النظري المدرب الوارد اسمه بعده:</p>
            @php
                $moniteur = $dossier->carte_moniteur ?? '';
                $moniteurParts = explode('-', $moniteur, 2);
                $moniteurName = $moniteurParts[1] ?? '';
                $moniteurLicense = $moniteurParts[0] ?? '';
            @endphp
            <p>اسم المدرب: {{ $moniteurName }}</p>
            <p>رقم رخصته: {{ $moniteurLicense }}</p>
            <p>وأشرف على التكوين التطبيقي المدرب الوارد اسمه بعده:</p>
            <p>اسم المدرب: {{ $moniteurName }}</p>
            <p>رقم رخصته: {{ $moniteurLicense }}</p>
            <p>كما تلقى (تلقت) تكوينه (ها) بواسطة المركبة من صنف "{{ $dossier->category }}"  المسجلة تحت رقم: {{ $dossier->car_matricule }} في اسم المؤسسة.</p>
        </div>

        <div class="signature">
            <p>طابع المؤسسة واسم وتوقيع الممثل القانوني للمؤسسة</p>
        </div>

        <div class="date-input" style="text-align: center; margin-top: 20px;">
            <label for="contractDateInput">تاريخ العقد:</label>
            <input type="date" id="contractDateInput" onchange="updateContractDate()">
        </div>

        <button class="print-button" onclick="printFiche()">طباعة</button>
    </div>

    <script>
        function formatDate(dateString) {
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }
        function updateContractDate() {
            const dateInput = document.getElementById('contractDateInput').value;
            const datePlaceholder = document.getElementById('contractDatePlaceholder');
            if (dateInput) {
                const formattedDate = formatDate(dateInput);
                datePlaceholder.textContent = formattedDate;
            } else {
                datePlaceholder.textContent = '..........................................................................................................';
            }
        }
        function printFiche() {
            var b = document.querySelector('.print-button');
            if (b) b.style.display = 'none';
            window.print();
            setTimeout(function(){ if (b) b.style.display = 'block'; }, 100);
        }
        window.onload = function() { printFiche(); };
    </script>
</body>
</html>


