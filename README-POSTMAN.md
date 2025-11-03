# Lotto Backend API - Postman Collection

Bu dosya, Lotto Backend API'sini test etmek için Postman Collection kullanım talimatlarını içerir.

## Kurulum

1. Postman uygulamasını açın
2. "Import" düğmesine tıklayın
3. `lotto-backend-postman-collection.json` dosyasını seçin
4. Collection başarıyla içe aktarıldıktan sonra, sol panelde "Lotto Backend API" koleksiyonunu göreceksiniz

## Ortam Değişkenleri

Collection, aşağıdaki ortam değişkenlerini kullanır:

- `base_url`: API'nin temel URL'i (varsayılan: http://localhost:8000)
- `auth_token`: Kimlik doğrulama token'ı

Bu değişkenleri ayarlamak için:

1. Postman'de "Environments" sekmesine gidin
2. "Create Environment" düğmesine tıklayın
3. Ortam adını "Lotto Backend" olarak girin
4. Değişkenleri ekleyin:
   - `base_url`: http://localhost:8000 (veya API'nizin çalıştığı URL)
   - `auth_token`: (Boş bırakın, login işleminden sonra doldurulacak)
5. "Save" düğmesine tıklayın
6. Sağ üst köşedeki açılır menüden "Lotto Backend" ortamını seçin

## Kimlik Doğrulama

1. "Auth" klasöründeki "Register" veya "Login" isteğini gönderin
2. Yanıttaki token değerini kopyalayın
3. Ortam değişkenlerinde `auth_token` değerini bu token ile güncelleyin

## API Endpoint Grupları

Collection, aşağıdaki endpoint gruplarını içerir:

1. **Auth**: Kullanıcı kaydı, girişi ve çıkışı
2. **Draw**: Çekilişleri görüntüleme, oluşturma ve yönetme
3. **Ticket**: Bilet satın alma ve görüntüleme
4. **Wallet**: Cüzdan işlemleri ve bakiye yükleme
5. **Frontend Integration**: Frontend entegrasyonu için özel API'ler

## Test İpuçları

- İstekleri sırasıyla test edin: önce kayıt olun, giriş yapın, sonra diğer işlemleri gerçekleştirin
- Admin işlemleri için uygun yetkiye sahip bir kullanıcı ile giriş yapın
- İstek gövdelerini (request body) gerektiğinde değiştirin
- Hata ayıklama için yanıtları (responses) kontrol edin

## Notlar

- API rotaları ve parametreler projenizin yapısına göre değişebilir
- Bazı endpoint'ler yetkilendirme gerektirir, bu durumda geçerli bir token gereklidir
- Test ortamında çalışırken gerçek para veya değerli veriler kullanmayın

