<?php
$title = "Operators"
?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title>		<?=$title?>		</title>
</head>
<body>
<h1>	<?=$title?>	</h1>
<details>
	<summary>Арифметические операторы</summary>
	<h2>+, -, *, /, %</h2>
	<?php
		$a = 2;
		$b = 3;

		echo "{$a} + {$b} = " . $a+$b;	echo '<br>';
		echo "{$a} - {$b} = " . $a-$b;	echo '<br>';
		echo "{$a} * {$b} = " . $a*$b;	echo '<br>';
		echo "{$a} / {$b} = " . $a/$b;	echo '<br>';
		echo "{$a} % {$b} = " . $a%$b;	echo '<br>';
		echo "{$a} ** {$b} = " . $a**$b;	echo '<br>';
	?>
</details>

<details>
	<summary>Операторы присваивания: =, +=, -=, *=, /=, %=, **=, .= </summary>
	Оператор присваивания (=) - переменной слева приваивает значение выражения справа.<br>
	<?php
	$a += $b;	echo "+= {$a}<br>"; 
	$a -= $b;	echo "-= {$a}<br>"; 
	$a *= $b;	echo "*= {$a}<br>"; 
	$a /= $b;	echo "/= {$a}<br>"; 
	$a %= $b;	echo "%= {$a}<br>"; 
	$a **= $b;	echo "**= {$a}<br>";

	$hello = "Hello";
	$world = "World";
	$hello .= $world;
	echo $hello . "<br>";
	?>
</details>

<details>
	<summary>	Операторы сравнения	</summary>
	==		&#8213;	равно<br>
	!=,<>	&#8213;	НЕ равно<br>
	===		&#8213;	сравнивает не только значения, но и типы данных;	<br>
	!==		&#8213;	сравнивает не только значения, но и типы данных;	<br>
	>		&#8213;	больше;<br>
	<		&#8213;	меньше;<br>
	>=		&#8213;	больше или равно;<br>
	<=		&#8213;	меньше или равно;<br>
</details>

<details>
	<summary>
		Логические операторы
	</summary>
	<h2>&&, ||, !</h2>
</details>
<hr />
<h1>Управляющие структуры (Flow controls)</h1>
<details>
<summary>Цикл 'for'</summary>
<table>
	<thead>
		<tr>
			<td>Столбик 1</td>	<td>Столбик 2</td>	<td>Столбик 3</td>
		</tr>
	</thead>
	<tbody>
		<?php
			for($i=0; $i<10; $i++)
			{
				echo '<tr>';
				for($j=0; $j<3; $j++)
				{
					echo '<td>';	echo $i+$j;		echo '</td>';
				}
				echo '</tr>';
			}
		?>
	</tbody>
</table>

<table>
	<thead>
		<tr>
			<td>Столбик 1</td>	<td>Столбик 2</td>	<td>Столбик 3</td>
		</tr>
	</thead>
	<tbody>
		<?php for($i=0; $i<10; $i++):?>
		<tr>
			<?php for($j=0; $j<3; $j++):?>
				<td>	<?=$i+$j?>	</td>
			<?php endfor?>
		</tr>
		<?php endfor?>
	</tbody>
</table>

</details>

</body>
</html>