Get-ChildItem -Path . -Filter *.php -Recurse | ForEach-Object {
    $content = Get-Content $_.FullName -Raw
    $newContent = $content -replace 'Patterns BAE', '<?php echo htmlspecialchars(get_setting_value(''site_name'', ''Patterns BAE'')); ?>'
    Set-Content $_.FullName $newContent -NoNewline
}
