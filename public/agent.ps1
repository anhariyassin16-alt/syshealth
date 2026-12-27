param(
    [Parameter(Mandatory)][string]$Token,
    [string]$Server = "http://127.0.0.1:8000"
)

while ($true) {
    $cpu = [int](Get-CimInstance Win32_Processor | Measure-Object LoadPercentage -Average).Average
    $os = Get-CimInstance Win32_OperatingSystem
    $ram = [int](100 - $os.FreePhysicalMemory * 100 / $os.TotalVisibleMemorySize)
    $c = Get-CimInstance Win32_LogicalDisk -Filter "DeviceID='C:'"
    $disk = [int](100 - $c.FreeSpace * 100 / $c.Size)

    $top = @(Get-Process | Sort-Object WorkingSet64 -Descending | Select-Object -First 5 |
        ForEach-Object { @{ name = $_.ProcessName; ram = [int]($_.WorkingSet64 / 1MB) } })

    # Noms des applications ouvertes uniquement (sans les titres des fenêtres)
    $apps = @(Get-Process | Where-Object { $_.MainWindowTitle } |
        Select-Object -ExpandProperty ProcessName | Sort-Object -Unique | Select-Object -First 20)

    $body = @{ token = $Token; cpu = $cpu; ram = $ram; disk = $disk; processes = $top; apps = $apps } | ConvertTo-Json -Depth 3

    try {
        Invoke-RestMethod -Uri "$Server/api/metrics" -Method Post -Body $body -ContentType "application/json" -Headers @{ Accept = "application/json" } | Out-Null
        Write-Host "CPU $cpu% | RAM $ram% | Disque $disk% -> OK"
    } catch {
Write-Host "Erreur : $($_.Exception.Message)"
    }

Start-Sleep -Seconds 10
}