<?php
declare(strict_types=1);

function et_school_guide(string $exam, bool $showingRecords): void
{
    if ($showingRecords) {
        $title = 'Jinsi ya kusoma orodha';
        $instructions = [
            'Tafuta namba kamili ya mtihani ili kulinganisha rekodi husika.',
            match ($exam) {
                'psle' => 'Hakiki madaraja ya PSLE kwenye kiungo cha chanzo. Tumia awamu inayolingana na mwaka wa PSLE unapotafuta uchaguzi wa Kidato cha Kwanza.',
                'sfna' => 'Angalia matokeo kwa somo. Ikiwa daraja halieleweki, linganisha taarifa na chanzo au uliza mwalimu wa somo.',
                'ftna' => 'Angalia madaraja ya kila somo ili kujua maeneo ya kuimarisha kabla ya CSEE.',
                'csee' => 'Hakiki madaraja ya masomo na Division inapopatikana. Kwa uchaguzi wa Kidato cha Tano, tumia mwaka huohuo wa CSEE.',
                'acsee' => 'Linganisha madaraja ya masomo na rekodi rasmi kabla ya kuyatumia kwa maombi ya kuendelea na masomo.',
                default => 'Linganisha shule au chuo ulichopangiwa na orodha rasmi. Maelekezo ya kujiunga yakipatikana, hakiki tarehe na nyaraka zinazohitajika.',
            },
            'Rekodi ikikosekana, hakiki namba, mwaka au awamu na shule uliyotumia.',
        ];
    } else {
        $title = 'Jinsi ya kupata shule sahihi';
        $instructions = match ($exam) {
            'psle', 'sfna' => [
                'Tafuta kwa jina la shule ya msingi ambayo mwanafunzi alifanyia mtihani.',
                'Shule zikifanana majina, linganisha msimbo wa shule. Ikikosekana, hakiki mkoa, halmashauri na mwaka wa mtihani.',
            ],
            'form-one', 'form-five' => [
                'Anza na mkoa na halmashauri ya shule au kituo ambako mwanafunzi alifanya mtihani.',
                'Chagua shule uliyosoma ili kufungua orodha ya awamu hiyo. Shule zisipoonekana, hakiki mwaka na awamu.',
            ],
            default => [
                'Andika angalau herufi mbili za jina la shule au sehemu ya msimbo wa kituo cha mtihani.',
                'Shule zikifanana majina, linganisha msimbo wa kituo. Kama huioni shule yako, hakiki mwaka uliochagua.',
            ],
        };
    }
    ?>
    <details class="school-lookup-help">
        <summary><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></summary>
        <ul>
            <?php foreach ($instructions as $instruction): ?>
                <li><?= htmlspecialchars($instruction, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </details>
    <?php
}
