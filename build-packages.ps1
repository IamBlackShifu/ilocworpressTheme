$ErrorActionPreference = 'Stop'

$root = $PSScriptRoot
$packages = Join-Path $root 'packages'
$temp = Join-Path ([System.IO.Path]::GetTempPath()) ('iloc-packages-' + [guid]::NewGuid().ToString('N'))

New-Item -ItemType Directory -Path $packages -Force | Out-Null
New-Item -ItemType Directory -Path (Join-Path $temp 'iloc-precision') -Force | Out-Null
New-Item -ItemType Directory -Path (Join-Path $temp 'iloc-core') -Force | Out-Null

Copy-Item -Path (Join-Path $root 'iloc-precision\*') -Destination (Join-Path $temp 'iloc-precision') -Recurse -Force
Copy-Item -Path (Join-Path $root 'iloc-core\*') -Destination (Join-Path $temp 'iloc-core') -Recurse -Force

# Never ship a previously built archive inside the installable theme archive.
Get-ChildItem -LiteralPath (Join-Path $temp 'iloc-precision') -Filter '*.zip' -File | Remove-Item -Force
Get-ChildItem -LiteralPath (Join-Path $temp 'iloc-core') -Filter '*.zip' -File | Remove-Item -Force

function Build-Zip {
    param(
        [string]$ContentFolder,
        [string]$Output
    )
    if (Test-Path $Output) {
        Remove-Item -LiteralPath $Output -Force
    }
    # Compress-Archive stores Windows backslashes in entry names. PHP's ZipArchive,
    # and therefore WordPress, cannot then locate `theme-folder/style.css`.
    $parent = Split-Path -Parent $ContentFolder
    $leaf = Split-Path -Leaf $ContentFolder
    & tar.exe -a -cf $Output -C $parent $leaf
    if ($LASTEXITCODE -ne 0) {
        throw "Failed to build $Output"
    }
}

Build-Zip -ContentFolder (Join-Path $temp 'iloc-precision') -Output (Join-Path $packages 'iloc-precision-2.5.8.zip')
Build-Zip -ContentFolder (Join-Path $temp 'iloc-core') -Output (Join-Path $packages 'iloc-core-1.3.3.zip')

Remove-Item -LiteralPath $temp -Recurse -Force

Get-ChildItem -Path $packages -Filter '*.zip' |
    Where-Object { $_.Name -in @('iloc-precision-2.5.8.zip', 'iloc-core-1.3.3.zip') } |
    Select-Object Name, Length
