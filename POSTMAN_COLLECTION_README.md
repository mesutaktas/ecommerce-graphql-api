# E-Commerce GraphQL API - Postman Collection

Bu Postman collection, E-Commerce GraphQL API'sini test etmek için hazırlanmış kapsamlı bir koleksiyondur.

## 📁 Dosyalar

- `E-Commerce-GraphQL-API.postman_collection.json` - Ana Postman collection dosyası
- `E-Commerce-GraphQL-API.postman_environment.json` - Environment değişkenleri dosyası
- `POSTMAN_COLLECTION_README.md` - Bu dokümantasyon dosyası

## 🚀 Kurulum

### 1. Postman'e Import Etme

1. Postman uygulamasını açın
2. "Import" butonuna tıklayın
3. `E-Commerce-GraphQL-API.postman_collection.json` dosyasını seçin
4. `E-Commerce-GraphQL-API.postman_environment.json` dosyasını da import edin

### 2. Environment Ayarlama

1. Postman'de sağ üst köşeden environment seçicisini açın
2. "E-Commerce GraphQL API Environment" seçin
3. Environment değişkenlerini kontrol edin:
   - `base_url`: http://localhost/graphql (varsayılan)
   - Diğer değişkenler otomatik olarak doldurulacak

## 📋 Collection Yapısı

### 🔐 Authentication
- **Register User**: Yeni kullanıcı kaydı
- **Login User**: Kullanıcı girişi
- **Get Current User (Me)**: Mevcut kullanıcı bilgileri
- **Update Profile**: Profil güncelleme
- **Refresh Token**: Token yenileme
- **Logout**: Çıkış yapma

### 🛍️ Products
- **Get All Products**: Tüm ürünleri listele
- **Get Product by ID**: ID ile ürün getir
- **Search Products**: Ürün arama (Elasticsearch)
- **Create Product**: Yeni ürün oluştur (Admin)
- **Update Product**: Ürün güncelle (Admin)

### 📍 Addresses
- **Get My Addresses**: Kullanıcının adreslerini listele
- **Create Address**: Yeni adres oluştur
- **Update Address**: Adres güncelle
- **Delete Address**: Adres sil

### 📦 Orders
- **Get All Orders (Admin)**: Tüm siparişleri listele (Admin)
- **Get Order by ID**: ID ile sipariş getir
- **Get My Orders**: Kullanıcının siparişlerini listele
- **Checkout**: Sipariş oluştur ve ödeme

## 🔄 Kullanım Sırası

### 1. İlk Kurulum
1. Docker container'ları başlatın: `docker-compose up`
2. API'nin çalıştığını kontrol edin: http://localhost/graphql

### 2. Authentication Flow
1. **Register User** ile yeni kullanıcı oluşturun
2. Veya **Login User** ile mevcut kullanıcı ile giriş yapın
3. Token otomatik olarak `access_token` değişkenine kaydedilir
4. **Get Current User (Me)** ile giriş kontrolü yapın

### 3. Product Operations
1. **Get All Products** ile mevcut ürünleri görün
2. **Search Products** ile ürün arama yapın
3. **Create Product** ile yeni ürün ekleyin (authentication gerekli)

### 4. Address Management
1. **Create Address** ile adres ekleyin
2. **Get My Addresses** ile adreslerinizi görün
3. **Update Address** ile adres güncelleyin

### 5. Order Process
1. **Checkout** ile sipariş oluşturun
2. **Get My Orders** ile siparişlerinizi görün

## 🔧 Environment Variables

Collection otomatik olarak şu değişkenleri yönetir:

- `base_url`: API base URL'i
- `access_token`: JWT authentication token
- `user_id`: Giriş yapan kullanıcının ID'si
- `product_id`: Son oluşturulan/getirilen ürün ID'si
- `address_id`: Son oluşturulan/getirilen adres ID'si
- `order_id`: Son oluşturulan/getirilen sipariş ID'si

## 📝 Test Scripts

Collection'da otomatik test scriptleri bulunur:

- **Authentication**: Token'ları otomatik olarak kaydeder
- **Response Validation**: Başarılı response'ları kontrol eder
- **Variable Management**: ID'leri otomatik olarak environment'a kaydeder

## 🛠️ Özelleştirme

### Base URL Değiştirme
Environment'da `base_url` değişkenini güncelleyin:
- Local: `http://localhost/graphql`
- Production: `https://your-domain.com/graphql`

### Authentication
Tüm korumalı endpoint'ler Bearer token authentication kullanır. Token otomatik olarak login/register işlemlerinden sonra ayarlanır.

## 🔍 GraphQL Playground

API'yi manuel olarak test etmek için GraphQL Playground'u kullanabilirsiniz:
- URL: http://localhost/graphql
- Browser'da açarak interaktif sorgu editörü kullanabilirsiniz

## 📊 Monitoring

Collection'da her request için response time ve status code kontrolü yapılır. Postman'in test sonuçları sekmesinden detayları görebilirsiniz.

## 🐛 Troubleshooting

### Common Issues

1. **Connection Error**: Docker container'ların çalıştığını kontrol edin
2. **Authentication Error**: Token'ın geçerli olduğunu kontrol edin
3. **GraphQL Errors**: Request body'deki GraphQL syntax'ını kontrol edin

### Debug Tips

1. Postman Console'u açın (View > Show Postman Console)
2. Request/Response detaylarını inceleyin
3. Environment değişkenlerinin doğru ayarlandığını kontrol edin

## 📚 Additional Resources

- [GraphQL Documentation](https://graphql.org/learn/)
- [Postman Documentation](https://learning.postman.com/)
- [Laravel Lighthouse Documentation](https://lighthouse-php.com/)

---

**Not**: Bu collection, E-Commerce GraphQL API'sinin tüm temel özelliklerini kapsar. Yeni endpoint'ler eklendikçe collection güncellenmelidir.