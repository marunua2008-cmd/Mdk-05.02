<h2> Задание 1 </h2>
<p> Дана строка символов, среди которых есть одна открывающаяся и одна закрывающаяся скобка. Вывести на экран все символы, расположенные внутри этих скобок.</p>
<?php 
$str = "Hello (world)";
function TextInBrakets($str){
    $res = '';
    $inside = false; // снар и б не нужны
    $len = strlen($str);

    for ($i = 0; $i < $len; $i++) { 
        if ($str[$i] === '(') { // проверяет если символ строго равен открыв скобке
            $inside = true; // если тек символ равен то внутри
            continue;
        }
        if ($str[$i] === ')') {
            $inside = false;
            break; // если тек символ равен то выходим из цикла
        }
        if ($inside) {
            $res .= $str[$i];
        }
    }
    return $res;
}
echo TextInBrakets($str);
?>
<h2> Задание 2 </h2>
<p> Дана строка, заканчивающаяся точкой. Подсчитать, сколько слов в строке.</p>
<?php
$str = "Hello world.";
function countWorlds($str) {
    $count = 0;
    $inWord = false;
    $len = strlen($str);

    for ($i = 0; $i < $len; $i++) { // если тек символ не пробел и не точка
        if ($str[$i] === '.') {// цикл натфк на . обрыв
            break;
        }
        if ($str[$i] !== ' ') { // если тик символ не пробел
            if (!$inWord) {
                $inWord = true;
                $count++; 
            }
        } else {
            $inWord = false;
        }
    }
    return $count;
} 
echo countWorlds($str);
 ?>
<h2> Задание 3 </h2>
<p> Дана строка. Найти в ней те слова, которые начинаются и оканчиваются одной и той же буквой. Вывести эти слова на экран.</p>
<?php 
$str = 'mum hello pop';
function findSameLatterWorld($str) {
    $resultWords = [];
    $currentWord = '';
    $len = strlen($str);

    for ($i = 0; $i <= $len; $i++) {
        if ($i === $len || $str[$i] === ' ' || $str[$i] === '.') {
            $wordLen = strlen($currentWord);
            if ($wordLen > 0 && $currentWord[0] === $currentWord[$wordLen - 1]) {
                $resultWords[] = $currentWord;
            }
            $currentWord = '';
        } else {
            $currentWord .= $str[$i];
        }
    }
    return $resultWords;
}
echo implode( ',', findSameLatterWorld($str)) ;
?>