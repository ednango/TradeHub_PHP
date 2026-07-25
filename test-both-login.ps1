# Test Login cho Admin và Seller
Write-Host "`n=== TESTING LOGIN ===" -ForegroundColor Cyan

# Test Seller1
Write-Host "`n--- Test Seller1 ---" -ForegroundColor Yellow
$body1 = @{
    email = "seller1@example.com"
    password = "password123"
} | ConvertTo-Json

try {
    $response1 = Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/auth/login" `
        -Method POST -ContentType "application/json" -Body $body1
    Write-Host "✓ Seller1 Login SUCCESS!" -ForegroundColor Green
    Write-Host "Token: $($response1.data.access_token.Substring(0,50))..." -ForegroundColor Gray
} catch {
    Write-Host "✗ Seller1 Login FAILED!" -ForegroundColor Red
    Write-Host "Status: $($_.Exception.Response.StatusCode.value__)" -ForegroundColor Red
    if ($_.ErrorDetails.Message) {
        $_.ErrorDetails.Message
    }
}

Start-Sleep -Seconds 1

# Test Admin
Write-Host "`n--- Test Admin ---" -ForegroundColor Yellow
$body2 = @{
    email = "admin@tradehub.com"
    password = "password123"
} | ConvertTo-Json

try {
    $response2 = Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/auth/login" `
        -Method POST -ContentType "application/json" -Body $body2
    Write-Host "✓ Admin Login SUCCESS!" -ForegroundColor Green
    Write-Host "Token: $($response2.data.access_token.Substring(0,50))..." -ForegroundColor Gray
} catch {
    Write-Host "✗ Admin Login FAILED!" -ForegroundColor Red
    Write-Host "Status: $($_.Exception.Response.StatusCode.value__)" -ForegroundColor Red
    if ($_.ErrorDetails.Message) {
        Write-Host "`nError Details:" -ForegroundColor Yellow
        $_.ErrorDetails.Message
    }
}
