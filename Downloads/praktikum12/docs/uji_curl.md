# Uji Endpoint dengan curl (opsional, selain DevTools/Postman)

Ganti `localhost/Lab10Web` jika berbeda. Di Windows PowerShell gunakan `curl.exe`.

```bash
# 1. GET daftar (200)
curl -i http://localhost/Lab10Web/api/artikel.php

# 2. GET satu artikel (200) / tidak ada (404) / ID salah (400)
curl -i "http://localhost/Lab10Web/api/artikel.php?id=1"
curl -i "http://localhost/Lab10Web/api/artikel.php?id=99999"
curl -i "http://localhost/Lab10Web/api/artikel.php?id=abc"

# 3. POST tanpa login (401, JSON bukan redirect)
curl -i -X POST http://localhost/Lab10Web/api/artikel.php \
  -H "Content-Type: application/json" \
  -d '{"judul":"Tes","isi":"Isi tes"}'

# 4. Method tidak didukung (405)
curl -i -X OPTIONS http://localhost/Lab10Web/api/artikel.php
```

POST/PUT/DELETE valid memerlukan cookie session + header X-CSRF-Token,
jadi paling mudah diuji lewat halaman `artikel/api-demo` setelah login.
