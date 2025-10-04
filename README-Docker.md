# Docker Deployment Guide

Bu rehber, E-Commerce GraphQL API'sinin Docker ile nasıl dağıtılacağını açıklar.

## Gereksinimler

- Docker 20.10+
- Docker Compose 2.0+
- En az 4GB RAM
- En az 10GB disk alanı

## Hızlı Başlangıç

```bash
# Projeyi klonlayın
git clone <repository-url>
cd ecommerce-graphql-api

# Deployment scriptini çalıştırın
./docker/deploy.sh development
```

## Servis Mimarisi

### Ana Servisler

1. **Nginx** (Reverse Proxy)
   - Port: 80
   - Rate limiting ve güvenlik başlıkları
   - Static dosya servisi
   - PHP-FPM ile upstream bağlantısı

2. **PHP-FPM** (Uygulama Sunucusu)
   - Laravel 10 uygulaması
   - GraphQL endpoint'leri
   - Queue worker'lar

3. **PostgreSQL** (Veritabanı)
   - Persistent data storage
   - Backup ve recovery desteği

4. **Redis** (Cache & Queue)
   - Session storage
   - Cache layer
   - Queue backend

5. **Elasticsearch** (Arama)
   - Full-text search
   - Product indexing
   - Analytics

## Güvenlik Özellikleri

### Ağ Güvenliği
- Dahili Docker network kullanımı
- Sadece Nginx'in dış dünyaya açık portu (80)
- Servisler arası güvenli iletişim

### Gizli Anahtar Yönetimi
- Docker secrets kullanımı
- Otomatik güvenli şifre üretimi
- Environment variable'lar ile yapılandırma

### Güvenlik Başlıkları
- X-Frame-Options
- X-XSS-Protection
- X-Content-Type-Options
- Content-Security-Policy
- Rate limiting

## Kaynak Yönetimi

### CPU ve RAM Sınırları
```yaml
# Development
nginx: 0.5 CPU, 256MB RAM
php-fpm: 1.0 CPU, 512MB RAM
postgres: 1.0 CPU, 1GB RAM
redis: 0.5 CPU, 256MB RAM
elasticsearch: 1.0 CPU, 1GB RAM

# Production
nginx: 1.0 CPU, 512MB RAM (2 replicas)
php-fpm: 2.0 CPU, 1GB RAM (3 replicas)
postgres: 2.0 CPU, 2GB RAM
redis: 1.0 CPU, 512MB RAM
elasticsearch: 2.0 CPU, 2GB RAM
```

### Log Yönetimi
- JSON format loglar
- Otomatik log rotation
- Maksimum dosya boyutu: 10MB (dev), 50MB (prod)
- Maksimum dosya sayısı: 3 (dev), 5 (prod)

## Health Check'ler

Her servis için otomatik health check'ler:
- **Nginx**: HTTP health endpoint
- **PHP-FPM**: Laravel application check
- **PostgreSQL**: Database connection test
- **Redis**: Ping test
- **Elasticsearch**: Cluster health check

## Deployment Komutları

### Development Ortamı
```bash
# Servisleri başlat
docker-compose up -d

# Logları görüntüle
docker-compose logs -f

# Servisleri durdur
docker-compose down
```

### Production Ortamı
```bash
# Production deployment
./docker/deploy.sh production

# Monitoring ile birlikte
docker-compose -f docker-compose.yml -f docker-compose.prod.yml -f docker/monitoring/docker-compose.monitoring.yml up -d
```

### Maintenance Komutları
```bash
# Database migration
docker-compose exec php-fpm php artisan migrate

# Cache temizleme
docker-compose exec php-fpm php artisan cache:clear

# Queue worker restart
docker-compose restart queue-worker

# Backup oluşturma
docker-compose exec postgres pg_dump -U laravel ecommerce > backup.sql
```

## Monitoring ve İzleme

### Prometheus Metrics
- Application metrics
- System metrics
- Database metrics
- Redis metrics
- Elasticsearch metrics

### Grafana Dashboards
- System overview
- Application performance
- Database performance
- Error tracking

### Log Aggregation
- Centralized logging
- Log parsing ve filtering
- Alert rules

## Troubleshooting

### Yaygın Sorunlar

1. **Servis başlamıyor**
   ```bash
   docker-compose logs <service-name>
   ```

2. **Database bağlantı hatası**
   ```bash
   docker-compose exec php-fpm php artisan tinker
   ```

3. **Memory yetersizliği**
   - Docker Desktop memory limitini artırın
   - Swap kullanımını kontrol edin

4. **Port çakışması**
   - Kullanılan portları kontrol edin: `netstat -tulpn`
   - docker-compose.yml'de port değiştirin

### Debug Modu
```bash
# Debug modunda başlat
APP_DEBUG=true docker-compose up -d

# Container içine gir
docker-compose exec php-fpm bash
```

## Backup ve Recovery

### Database Backup
```bash
# Backup oluştur
docker-compose exec postgres pg_dump -U laravel ecommerce > backup_$(date +%Y%m%d_%H%M%S).sql

# Backup restore
docker-compose exec -T postgres psql -U laravel ecommerce < backup.sql
```

### Volume Backup
```bash
# Tüm volume'ları backup al
docker run --rm -v ecommerce-graphql-api_postgres_data:/data -v $(pwd):/backup alpine tar czf /backup/postgres_backup.tar.gz -C /data .
```

## Scaling

### Horizontal Scaling
```bash
# PHP-FPM worker'ları artır
docker-compose up -d --scale php-fpm=3

# Queue worker'ları artır
docker-compose up -d --scale queue-worker=2
```

### Vertical Scaling
- docker-compose.yml'de resource limits'i artırın
- Servisleri restart edin

## Güvenlik Kontrol Listesi

- [ ] Secrets dosyaları güvenli şifreler içeriyor
- [ ] Production'da debug modu kapalı
- [ ] Database şifreleri güçlü
- [ ] Nginx güvenlik başlıkları aktif
- [ ] Rate limiting yapılandırılmış
- [ ] Log dosyaları düzenli temizleniyor
- [ ] Backup stratejisi uygulanmış
- [ ] Monitoring aktif
- [ ] SSL/TLS sertifikaları geçerli (production)

## Performans Optimizasyonu

### Database
- Connection pooling
- Query optimization
- Index optimization
- Regular VACUUM

### Cache
- Redis memory policy
- Cache hit ratio monitoring
- Cache invalidation strategy

### Application
- OPcache enabled
- Composer autoloader optimization
- Asset minification
- CDN kullanımı (production)

## Support

Sorunlar için:
1. Logları kontrol edin
2. Health check'leri kontrol edin
3. Resource kullanımını kontrol edin
4. GitHub issues'a rapor edin