# $ErrorActionPreference = 'Stop'

# $repositoryRoot = Split-Path -Parent $PSScriptRoot
# $envFile = Join-Path $repositoryRoot '.env'
# $envExample = Join-Path $repositoryRoot '.env.example'

# if (-not (Test-Path $envFile)) {
#     Copy-Item $envExample $envFile
# }

# Push-Location $repositoryRoot
# try {
#     docker compose up -d --build --pull always
#     if ($LASTEXITCODE -ne 0) {
#         throw "docker compose failed with exit code $LASTEXITCODE"
#     }
# }
# finally {
#     Pop-Location
# }
