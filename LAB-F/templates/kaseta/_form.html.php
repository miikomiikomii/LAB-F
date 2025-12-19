<?php
    /** @var $kaseta ?\App\Model\Kaseta */
?>

<div class="form-group">
    <label for="nazwa">Nazwa</label>
    <input type="text" id="nazwa" name="kaseta[nazwa]" value="<?= $kaseta ? $kaseta->getNazwa() : '' ?>">
</div>

<div class="form-group">
    <label for="opis">Opis</label>
    <textarea id="opis" name="kaseta[opis]"><?= $kaseta ? $kaseta->getOpis() : '' ?></textarea>
</div>

<div class="form-group">
    <label for="cena">Cena</label>
    <input type="text" id="cena" name="kaseta[cena]" value="<?= $kaseta ? $kaseta->getCena() : '' ?>">
</div>

<div class="form-group">
    <label></label>
    <input type="submit" value="Submit">
</div>
