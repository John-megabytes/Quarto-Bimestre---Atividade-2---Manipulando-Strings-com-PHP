<?php
$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");
//parte_1
$nome = "Maria Clara da Silva";

echo "1. " . mb_strlen(str_replace(" ", "", $nome)) . "\n";
echo "2. " . strtoupper($nome) . "\n";
echo "3. " . strtolower($nome) . "\n";
echo "4. " . explode(" ", $nome)[0] . "\n";
echo "5. " . str_replace("a", "@", $nome) . "\n";

//parte_2
$livro = file_get_contents(__DIR__ . "/alice_pt_br.txt");
$min = mb_strtolower($livro);

echo "6. bytes: " . strlen($livro) . " | caracteres: " . mb_strlen($livro) . "\n";

echo "8. linhas: " . substr_count($livro, "\n") . "\n";
echo '9. "alice" aparece ' . substr_count($livro, "Alice") . " vezes.\n";
echo "10a. " . substr_count($livro, "alice") . "\n";
echo "10b. " . substr_count($min, "alice") . "\n";

echo "11. " . substr_count($min, "mente") . "\n";


foreach (["rei", "gato", "a"] as $p) {
    echo "12. $p: " . substr_count($min, $p) . " x " . preg_match_all("/\b$p\b/u", $min) . "\n";
}


$nomes = ["chapeleiro", "coelho", "gato", "lagarta", "duquesa", "lebre", "grifo", "tartaruga"];
foreach ($nomes as $n) {
    $total[$n] = substr_count($min, mb_strtolower($n));
}
arsort($total);

echo "13.\n";
foreach ($total as $n => $t) {
    echo str_pad($n, 15) . number_format($t) . "\n";
}

preg_match_all('/\p{L}+/u', $livro, $palavras);
$maior = "";
foreach ($palavras[0] as $p) {
    if (mb_strlen($p) > mb_strlen($maior)) {
        $maior = $p;
    }
}
echo "14. $maior\n";

$exc = substr_count($livro, "!");
$int = substr_count($livro, "?");
echo "15. ! = $exc | ? = $int\n";
echo $exc > $int ? "mais exclamativo\n" : "mais interrogativo\n";
