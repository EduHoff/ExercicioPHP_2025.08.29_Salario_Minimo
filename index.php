<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Salário Mínimo</title>
</head>
<body>
    <?php

        $salario = $_POST["salario"] ?? 0;

        $data = date("d/m/Y");
        $url = 'https://api.bcb.gov.br/dados/serie/bcdata.sgs.1619/dados?formato=json&dataInicial='. $data . '&dataFinal=' . $data;
        $dados = json_decode(file_get_contents($url), true);
        $salario_minimo =  $dados[0]["valor"];

        $padrao = new NumberFormatter('pt_BR', NumberFormatter::CURRENCY);
        
        

        if($salario >= $quantidade_salarios_minimos){
            $quantidade_salarios_minimos = floor($salario / $salario_minimo);
            $resto_salario = $salario % $salario_minimo;
        }else{
            $quantidade_salarios_minimos = 0;
            $resto_salario = $salario;
        }

    ?>

    <main>
        <h1>Informe seu salário</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="dividendo">Salário</label>
            <input type="number" name="salario" step="0.01" value="<?=$salario?>">
            <p>Considerando um salário mínimo de <?=numfmt_format_currency($padrao, $salario_minimo, "BRL");?></p>
            <input type="submit" value="Calcular">
        </form>
    </main>

    <section>
        <h2>Resultado final</h2>
        <p>Quem recebe um salário de <?=numfmt_format_currency($padrao, $salario, "BRL");?> ganha <?=$quantidade_salarios_minimos?> salários mínimos + <?=numfmt_format_currency($padrao, $resto_salario, "BRL");?> </p>
    </section>
    
</body>
</html>