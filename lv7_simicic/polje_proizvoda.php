<?php
?>

<label for="naziv">Naziv:</label>
<input type="text" name="naziv" id="naziv" value="<?= e($proizvod["naziv"]) ?>" required>

<label for="opis">Opis:</label>
<textarea name="opis" id="opis" rows="4"><?= e($proizvod["opis"]) ?></textarea>


<label for="kolicina">Količina:</label>
<input type="number" name="kolicina" id="kolicina" min="0" step="1" value="<?= e($proizvod["kolicina"]) ?>" required>

<label for="cijena">Cijena (€):</label>
<input type="number" name="cijena" id="cijena" min="0" step="0.01" value="<?= e($proizvod["cijena"]) ?>" required>