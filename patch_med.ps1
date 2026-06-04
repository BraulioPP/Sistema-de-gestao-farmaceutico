$path = 'medicamentos.php'
$text = Get-Content $path -Raw
$old = @'
                        <div class="col-md-6 mb-3">
                            <label for="fabricante" class="form-label">Fabricante</label>
                            <input type="text" class="form-control" name="fabricante" id="med_fabricante">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="dosagem" class="form-label">Dosagem</label>
                            <input type="text" class="form-control" name="dosagem" id="med_dosagem">
                        </div>
'@
$replace = @'
                        <div class="col-md-4 mb-3">
                            <label for="fabricante" class="form-label">Fabricante</label>
                            <input type="text" class="form-control" name="fabricante" id="med_fabricante">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="dosagem" class="form-label">Dosagem</label>
                            <input type="text" class="form-control" name="dosagem" id="med_dosagem">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="unidade" class="form-label">Unidade</label>
                            <input type="text" class="form-control" name="unidade" id="med_unidade" placeholder="Ex: comprimido, ml">
                        </div>
'@
if ($text -notlike "*$old*") {
    Write-Error 'Pattern not found'
    exit 1
}
$new = $text -replace [regex]::Escape($old), $replace
Set-Content $path -Value $new -Encoding UTF8
Write-Output 'updated'
