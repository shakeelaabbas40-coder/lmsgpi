Add-Type -AssemblyName System.Drawing

$srcPath = "C:\Users\farman vcds\.gemini\antigravity\brain\159b7e50-bfcc-4d05-bbec-b0a947dac45d\.user_uploaded\media_1795863227189_529d1a4c.jpg"
$destFull = "c:\laravel\lms\public\images\faculty\tahir.jpg"
$destAvatar = "c:\laravel\lms\public\images\faculty\tahir_avatar.jpg"

$srcImg = [System.Drawing.Image]::FromFile($srcPath)
Write-Host "Source image dimensions: $($srcImg.Width) x $($srcImg.Height)"

# Copy full resolution
Copy-Item $srcPath $destFull -Force

# Create square crop for avatar
$cropSize = [Math]::Min($srcImg.Width, $srcImg.Height)
$cropX = [int](($srcImg.Width - $cropSize) / 2)
# Keep crop slightly higher up to capture face and Pakistan cap nicely
$cropY = 0

$rect = New-Object System.Drawing.Rectangle($cropX, $cropY, $cropSize, $cropSize)
$bmpCrop = New-Object System.Drawing.Bitmap(512, 512)
$graphics = [System.Drawing.Graphics]::FromImage($bmpCrop)
$graphics.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
$graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
$graphics.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality

$destRect = New-Object System.Drawing.Rectangle(0, 0, 512, 512)
$graphics.DrawImage($srcImg, $destRect, $rect, [System.Drawing.GraphicsUnit]::Pixel)

$bmpCrop.Save($destAvatar, [System.Drawing.Imaging.ImageFormat]::Jpeg)

$graphics.Dispose()
$bmpCrop.Dispose()
$srcImg.Dispose()

Write-Host "Tahir images created successfully:"
Get-Item $destFull, $destAvatar | Select-Object Name, Length, LastWriteTime
