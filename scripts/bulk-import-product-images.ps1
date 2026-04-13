param(
    [string]$SourceDir = ".\\imports\\product-images",
    [string]$ProjectRoot = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path,
    [string]$DbName = "",
    [string]$DbUser = "root",
    [string]$DbPass = "",
    [string]$MySqlExe = "C:\\xampp\\mysql\\bin\\mysql.exe",
    [switch]$DryRun
)

Set-StrictMode -Version Latest
$ErrorActionPreference = "Stop"

function Get-EnvValue {
    param(
        [string]$EnvPath,
        [string]$Key
    )

    if (-not (Test-Path $EnvPath)) { return $null }
    $lines = Get-Content -Path $EnvPath -ErrorAction SilentlyContinue
    foreach ($line in $lines) {
        $t = $line.Trim()
        if ($t -eq "" -or $t.StartsWith("#")) { continue }
        $parts = $t.Split("=", 2)
        if ($parts.Length -lt 2) { continue }
        $k = $parts[0].Trim()
        if ($k -ne $Key) { continue }
        $v = $parts[1].Trim().Trim('"')
        if ($v -eq "") { return $null }
        return $v
    }
    return $null
}

if ([string]::IsNullOrWhiteSpace($DbName)) {
    $envPath = Join-Path $ProjectRoot ".env"
    $DbName = Get-EnvValue -EnvPath $envPath -Key "DB_NAME"
    if ([string]::IsNullOrWhiteSpace($DbName)) {
        $DbName = "ecommerce_app"
    }
}

function Convert-ToSlug {
    param([string]$Value)

    $slug = $Value.ToLowerInvariant()
    $slug = [regex]::Replace($slug, "[^a-z0-9]+", "-")
    $slug = $slug.Trim("-")
    if ([string]::IsNullOrWhiteSpace($slug)) {
        return "product"
    }
    return $slug
}

function New-MySqlArgs {
    param(
        [string]$DbNameValue,
        [string]$DbUserValue,
        [string]$DbPassValue,
        [string]$Sql
    )

    $args = @("-u", $DbUserValue, "-D", $DbNameValue, "-N", "-e", $Sql)
    if (-not [string]::IsNullOrWhiteSpace($DbPassValue)) {
        $args = @("-u", $DbUserValue, "-p$DbPassValue", "-D", $DbNameValue, "-N", "-e", $Sql)
    }
    return $args
}

if (-not (Test-Path $MySqlExe)) {
    throw "MySQL executable not found at $MySqlExe"
}

$sourcePath = Resolve-Path -Path $SourceDir -ErrorAction SilentlyContinue
if (-not $sourcePath) {
    throw "Source directory not found: $SourceDir"
}
$sourcePath = $sourcePath.Path

$targetDir = Join-Path $ProjectRoot "public\\assets\\products"
if (-not (Test-Path $targetDir)) {
    New-Item -ItemType Directory -Force -Path $targetDir | Out-Null
}

$productSql = "SELECT id, name FROM products ORDER BY id;"
$productArgs = New-MySqlArgs -DbNameValue $DbName -DbUserValue $DbUser -DbPassValue $DbPass -Sql $productSql
$rows = & $MySqlExe @productArgs

if (-not $rows) {
    throw "No products found in database '$DbName'."
}

$idToSlug = @{}
$slugToId = @{}
foreach ($row in $rows) {
    $parts = $row -split "`t", 2
    if ($parts.Length -lt 2) { continue }
    $id = [int]$parts[0]
    $name = $parts[1]
    $slug = Convert-ToSlug $name
    $idToSlug[$id] = $slug
    $slugToId[$slug] = $id
}

$allowedExt = @(".jpg", ".jpeg", ".png", ".webp", ".gif", ".svg")
$files = @(Get-ChildItem -Path $sourcePath -File | Where-Object { $allowedExt -contains $_.Extension.ToLowerInvariant() })

if ($files.Count -eq 0) {
    Write-Host "No image files found in $sourcePath"
    exit 0
}

$updates = New-Object System.Collections.Generic.List[string]
$copied = 0
$skipped = 0

foreach ($file in $files) {
    $nameNoExt = $file.BaseName
    $productId = $null

    if ($nameNoExt -match "^(\d+)(?:[-_].*)?$") {
        $candidateId = [int]$matches[1]
        if ($idToSlug.ContainsKey($candidateId)) {
            $productId = $candidateId
        }
    }

    if (-not $productId) {
        $candidateSlug = Convert-ToSlug $nameNoExt
        if ($slugToId.ContainsKey($candidateSlug)) {
            $productId = [int]$slugToId[$candidateSlug]
        }
    }

    if (-not $productId) {
        $skipped++
        Write-Host "Skipped (no product match): $($file.Name)" -ForegroundColor Yellow
        continue
    }

    $slug = $idToSlug[$productId]
    $targetFile = "$slug$($file.Extension.ToLowerInvariant())"
    $targetPath = Join-Path $targetDir $targetFile
    $imageUrl = "/assets/products/$targetFile"

    if (-not $DryRun) {
        Copy-Item -Path $file.FullName -Destination $targetPath -Force
    }

    $escapedUrl = $imageUrl.Replace("'", "''")
    $updates.Add("UPDATE products SET image_url='$escapedUrl' WHERE id=$productId;")
    $copied++
    Write-Host "Mapped $($file.Name) -> product #$productId ($slug)" -ForegroundColor Green
}

if ($updates.Count -gt 0) {
    if ($DryRun) {
        Write-Host ""
        Write-Host "Dry run complete. SQL preview:" -ForegroundColor Cyan
        $updates | ForEach-Object { Write-Host $_ }
    } else {
        $sql = "START TRANSACTION; " + ($updates -join " ") + " COMMIT;"
        $updateArgs = New-MySqlArgs -DbNameValue $DbName -DbUserValue $DbUser -DbPassValue $DbPass -Sql $sql
        & $MySqlExe @updateArgs | Out-Null
        Write-Host ""
        Write-Host "Database updated for $($updates.Count) products." -ForegroundColor Cyan
    }
}

Write-Host ""
Write-Host "Done. Updated: $copied, Skipped: $skipped"
