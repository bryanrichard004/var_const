<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Const_Var</title>
</head>
<body>
    <h2>
        Bem-vindo ao Cetam!
    </h2>
    <?php 
    /*int = numero;
    string = caractere,
    boleano = true/false,
    float = 0.0 */
    
    $aluno = "Arnoldo shuaseneguer";
    $idade = "100 anos";
    
    /*a constante dentro do php é definida com "define" 
    entre () com aspas duplas 
    sendo a primeira a constante e a segunda a atribuicao
    de valor */

    define("instituicao","centro de educacao tec. do amazonas");

    
    echo "Olá aluno, aluno $aluno de $idade, Bem-vindo ao " . instituicao
    
    
    
    ?>
    
</body>
</html>