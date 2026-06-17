$ErrorActionPreference = 'Stop'

$Database = if ($env:SQLSERVER_DATABASE) { $env:SQLSERVER_DATABASE } else { 'property_mgmt' }
$Username = if ($env:SQLSERVER_USERNAME) { $env:SQLSERVER_USERNAME } else { 'property_app' }
$Password = if ($env:SQLSERVER_PASSWORD) { $env:SQLSERVER_PASSWORD } else { 'change-me-before-running' }

if ($Password -eq 'change-me-before-running') {
    throw 'Set SQLSERVER_PASSWORD before running this script.'
}

$root = Split-Path -Parent $PSScriptRoot
$log = Join-Path $root 'sqlserver-config-result.txt'

function Write-Result($message) {
    Add-Content -LiteralPath $log -Value $message
}

Remove-Item -LiteralPath $log -ErrorAction SilentlyContinue
Write-Result "Starting SQL Server configuration at $(Get-Date -Format o)"

$instanceReg = 'HKLM:\SOFTWARE\Microsoft\Microsoft SQL Server\MSSQL16.SQLEXPRESS\MSSQLServer'
$tcpReg = Join-Path $instanceReg 'SuperSocketNetLib\Tcp'
$ipAllReg = Join-Path $tcpReg 'IPAll'

Set-ItemProperty -Path $instanceReg -Name LoginMode -Value 2
Set-ItemProperty -Path $tcpReg -Name Enabled -Value 1
Set-ItemProperty -Path $ipAllReg -Name TcpDynamicPorts -Value ''
Set-ItemProperty -Path $ipAllReg -Name TcpPort -Value '1433'

Set-Service -Name SQLBrowser -StartupType Automatic
Start-Service -Name SQLBrowser -ErrorAction SilentlyContinue
Restart-Service -Name 'MSSQL$SQLEXPRESS' -Force
Start-Sleep -Seconds 10

Add-Type -AssemblyName System.Data
$connectionString = 'Server=localhost\SQLEXPRESS;Database=master;Integrated Security=True;TrustServerCertificate=True;Encrypt=False'
$connection = New-Object System.Data.SqlClient.SqlConnection $connectionString
$connection.Open()

$sql = @"
IF DB_ID(N'$Database') IS NULL
BEGIN
    CREATE DATABASE [$Database];
END;

IF SUSER_ID(N'$Username') IS NULL
BEGIN
    CREATE LOGIN [$Username] WITH PASSWORD = '$Password', CHECK_POLICY = OFF, CHECK_EXPIRATION = OFF;
END;

ALTER LOGIN [$Username] ENABLE;
ALTER AUTHORIZATION ON DATABASE::[$Database] TO [$Username];
"@

$command = $connection.CreateCommand()
$command.CommandText = $sql
$command.CommandTimeout = 60
$command.ExecuteNonQuery() | Out-Null
$connection.Close()

Write-Result 'SQL Server configured successfully.'
Write-Result "Database: $Database"
Write-Result "Login: $Username"
