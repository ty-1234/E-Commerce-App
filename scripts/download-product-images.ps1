param(
  [string]$ProjectRoot = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path,
  [string]$OutDir = "public\\assets\\products",
  [string]$Ext = "jpg",
  [int]$Size = 900
)

Set-StrictMode -Version Latest
$ErrorActionPreference = "Stop"

$outPath = Join-Path $ProjectRoot $OutDir
if (-not (Test-Path $outPath)) {
  New-Item -ItemType Directory -Force -Path $outPath | Out-Null
}

function Escape-Query([string]$q) {
  return [Uri]::EscapeDataString($q)
}

function Get-UnsplashUrl([string]$query, [int]$size) {
  # "featured" returns a single image (redirect) for the query.
  $q = Escape-Query $query
  return "https://source.unsplash.com/featured/${size}x${size}?$q"
}

Write-Host "Reading products from DB..." -ForegroundColor Cyan
$tsv = & php (Join-Path $PSScriptRoot "export-products.php")
if (-not $tsv) {
  throw "No products returned. Make sure DB is initialized (php .\scripts\init-db.php)."
}

$lines = @($tsv -split "`r?`n" | Where-Object { -not [string]::IsNullOrWhiteSpace($_) })

Write-Host ("Downloading {0} images to {1}..." -f $lines.Count, $outPath) -ForegroundColor Cyan

$downloaded = 0
$failed = 0

foreach ($line in $lines) {
  $parts = $line -split "`t", 3
  if ($parts.Length -lt 3) { continue }

  $id = $parts[0]
  $name = $parts[1]
  $slug = $parts[2]

  $fileName = "$slug.$Ext"
  $dest = Join-Path $outPath $fileName

  # Query tuned for e-commerce style shots.
  $query = "$name product photo isolated on white background"
  $url = Get-UnsplashUrl -query $query -size $Size

  try {
    Invoke-WebRequest -Uri $url -OutFile $dest -MaximumRedirection 5 -Headers @{ "User-Agent" = "SimpleStore/1.0" } | Out-Null
    $downloaded++
    Write-Host ("OK  #{0} {1} -> {2}" -f $id, $name, $fileName) -ForegroundColor Green
  } catch {
    $failed++
    Write-Host ("FAIL #{0} {1}" -f $id, $name) -ForegroundColor Red
  }
}

Write-Host ""
Write-Host ("Done. Downloaded: {0}, Failed: {1}" -f $downloaded, $failed) -ForegroundColor Cyan
Write-Host "Next: php .\scripts\set-product-images.php --ext=$Ext --base=/assets/products" -ForegroundColor Cyan

