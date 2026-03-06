<?php

$numCols = 4;

$tables = array(
    'C1*C2*C3#C4*C5*C6',
    'A*B*C*D#E*F*G#H*I*J',
    'Один*Два*Три*Четыре*Пять*Шесть',
    'Ряд1*Ряд2*Ряд3*Ряд4*Ряд5#Ряд6*Ряд7',
    'Ряд1#Ряд2#Ряд3#Ряд4#Ряд5#Ряд6#Ряд7',
    'Apple*Banana#Cherry*Date*Fig#Grape',
    'X*Y#Z',
    '1*2*3#4*5*6#7*8*9#10*11*12',
    'Alpha*Beta*Gamma#Delta*Epsilon',
    'Red*Green*Blue#Cyan*Magenta*Yellow*Black#White',
    'First*Second#Third*Fourth*Fifth#Sixth*Seventh*Eighth#Ninth*Tenth',
    '##',
    '#Строка2*Ячейка2#',
    '',
    'Только*Одна*Строка',
    '**#***#****',
    '###'
);

if ($numCols <= 0) {
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Ошибка</title>';
    echo '<link rel="stylesheet" href="style.css"></head><body>';
    echo '<div class="error">Неправильное число колонок</div>';
    echo '</body></html>';
    exit;
}

function buildRow($rowStr, $cols) {
    $rowStr = trim($rowStr);
    if ($rowStr === '') {
        return '';
    }

    $cells = explode('*', $rowStr);

    $hasNonEmpty = false;
    foreach ($cells as $c) {
        if (trim($c) !== '') { $hasNonEmpty = true; break; }
    }
    if (!$hasNonEmpty) {
        return '';
    }

    if (count($cells) > $cols) {
        $cells = array_slice($cells, 0, $cols);
    }
    
    while (count($cells) < $cols) {
        $cells[] = '';
    }

    $ret = '<tr>';
    for ($i = 0; $i < $cols; $i++) {
        $val = isset($cells[$i]) ? trim($cells[$i]) : '';
        $ret .= '<td>' . htmlspecialchars($val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td>';
    }
    $ret .= '</tr>';
    return $ret;
}

function outTable($structure, $cols, $index) {
    $rows = explode('#', $structure);

    $hasAnyRow = false;
    foreach ($rows as $r) {
        if ($r !== '') { $hasAnyRow = true; break; }
    }
    if (!$hasAnyRow) {
        echo '<div class="warning">В таблице нет строк</div>';
        return;
    }

    $htmlRows = '';
    foreach ($rows as $r) {
        $tr = buildRow($r, $cols);
        if ($tr !== '') $htmlRows .= $tr;
    }

    if ($htmlRows === '') {
        echo '<div class="warning">В таблице нет строк с заполненными ячейками</div>';
        return;
    }

    echo '<h2>Таблица №' . intval($index) . '</h2>';

    echo '<table class="data-table">';
    echo '<thead><tr>';
    for ($i = 1; $i <= $cols; $i++) {
        echo '<th>Колонка ' . $i . '</th>';
    }
    echo '</tr></thead>';
    echo '<tbody>' . $htmlRows . '</tbody>';
    echo '</table>';
}

?><!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>ЛР4 - Пользовательские функции. Вывод таблиц</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Лабораторная работа №4</h1>
    <p>Формирование таблиц по текстовым структурам (<?php echo intval($numCols); ?> колонки)</p>
  </header>

  <main>
    <section class="summary">
      <p>Число таблиц: <strong><?php echo count($tables); ?></strong></p>
      <p>Число колонок: <strong><?php echo intval($numCols); ?></strong></p>
    </section>

    <section class="tables">
      <?php
        for ($i = 0; $i < count($tables); $i++) {
            outTable($tables[$i], $numCols, $i + 1);
        }
      ?>
    </section>
  </main>

  <footer>
    <p>ЛР4, Зверев Захар, 241-351</p>
  </footer>
</body>
</html>