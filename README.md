# E-Commerce GraphQL API

Modern, scalable e-commerce GraphQL API built with Laravel, featuring clean architecture, Docker deployment, and comprehensive business logic.

## 🚀 Features

- **GraphQL API** with Laravel Lighthouse
- **Clean Architecture** (Domain-Driven Design)
- **Authentication** with Laravel Passport (JWT)
- **Product Management** with Elasticsearch search
- **Order Management** with state machine
- **Address Management** for users
- **Docker Deployment** with production-ready setup
- **Monitoring** with Grafana & Prometheus
- **Caching** with Redis
- **Database** PostgreSQL with optimized queries
- **Security** features (rate limiting, CORS, validation)

## 🏗️ Architecture

```
├── app/
│   ├── Application/          # Application layer (Use Cases, Commands)
│   ├── Domain/              # Domain layer (Entities, Services, Repositories)
│   ├── Infrastructure/      # Infrastructure layer (Eloquent, External APIs)
│   ├── GraphQL/            # GraphQL resolvers and mutations
│   └── Models/             # Eloquent models
├── graphql/
│   └── schema.graphql      # GraphQL schema definition
└── docker/                 # Docker configuration files
```

## 🛠️ Tech Stack

- **Backend**: Laravel 11, PHP 8.4+
- **GraphQL**: Laravel Lighthouse
- **Database**: PostgreSQL 15
- **Cache**: Redis 7
- **Search**: Elasticsearch 8
- **Authentication**: Laravel Passport
- **Containerization**: Docker & Docker Compose
- **Web Server**: Nginx

## 🚀 Quick Start

### Prerequisites

- Docker & Docker Compose
- Git

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/ecommerce-graphql-api.git
   cd ecommerce-graphql-api
   ```

2. **Generate secrets**
   ```bash
   chmod +x docker/generate-secrets.sh
   ./docker/generate-secrets.sh
   ```

3. **Start the application**
   ```bash
   docker-compose up -d
   ```

4. **Install dependencies and setup**
   ```bash
   docker-compose exec app composer install
   docker-compose exec app php artisan migrate --seed
   docker-compose exec app php artisan passport:install
   ```

5. **Access the application**
   - GraphQL Endpoint: http://localhost/graphql
   - GraphQL Playground: http://localhost/graphql-playground

## 📚 API Documentation

### Authentication

```graphql
# Register
mutation Register($input: RegisterInput!) {
  register(input: $input) {
    access_token
    token_type
    user {
      id
      name
      email
    }
  }
}

# Login
mutation Login($input: LoginInput!) {
  login(input: $input) {
    access_token
    token_type
    user {
      id
      name
      email
    }
  }
}
```

### Products

```graphql
# Get all products
query GetProducts {
  products {
    data {
      id
      name
      description
      price
      stock_quantity
      category
      brand
    }
  }
}

# Search products
query SearchProducts($query: String!, $filters: ProductFilters) {
  searchProducts(query: $query, filters: $filters) {
    id
    name
    price
    category
    brand
  }
}
```

### Orders

```graphql
# Checkout
mutation Checkout($input: CheckoutInput!) {
  checkout(input: $input) {
    id
    status
    total_amount
    items {
      product {
        name
      }
      quantity
      price
    }
  }
}
```

## 🔧 Development

### Running Tests

```bash
docker-compose exec app php artisan test
```

### Code Quality

```bash
# PHP CS Fixer
docker-compose exec app vendor/bin/php-cs-fixer fix

# PHPStan
docker-compose exec app vendor/bin/phpstan analyse
```

### Database Operations

```bash
# Run migrations
docker-compose exec app php artisan migrate

# Seed database
docker-compose exec app php artisan db:seed

# Fresh migration with seeding
docker-compose exec app php artisan migrate:fresh --seed
```

## 📊 Monitoring

Access monitoring dashboards:

- **Grafana**: http://localhost:3000 (admin/admin)
- **Prometheus**: http://localhost:9090

## 🔒 Security Features

- JWT Authentication with Laravel Passport
- Rate limiting on API endpoints
- CORS configuration
- Input validation and sanitization
- SQL injection prevention
- XSS protection
- Secure headers configuration

## 🐳 Docker Services

| Service | Port | Description |
|---------|------|-------------|
| app | 9000 | PHP-FPM application |
| nginx | 80, 443 | Web server |
| postgres | 5432 | PostgreSQL database |
| redis | 6379 | Redis cache |
| elasticsearch | 9200 | Search engine |
| grafana | 3000 | Monitoring dashboard |
| prometheus | 9090 | Metrics collection |

## 📁 Project Structure

```
├── app/
│   ├── Application/
│   │   ├── Auth/           # Authentication use cases
│   │   ├── Product/        # Product management
│   │   ├── Address/        # Address management
│   │   └── Order/          # Order processing
│   ├── Domain/
│   │   ├── Auth/           # User domain logic
│   │   ├── Product/        # Product domain logic
│   │   ├── Address/        # Address domain logic
│   │   └── Order/          # Order domain logic
│   ├── Infrastructure/
│   │   ├── Auth/           # User repository implementations
│   │   ├── Product/        # Product repository implementations
│   │   └── Elasticsearch/  # Search implementations
│   └── GraphQL/
│       ├── Mutations/      # GraphQL mutations
│       └── Queries/        # GraphQL queries
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── docker/                # Docker configuration
├── graphql/              # GraphQL schema
└── tests/                # Test files
```

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

If you encounter any issues or have questions:

1. Check the [Issues](https://github.com/YOUR_USERNAME/ecommerce-graphql-api/issues) page
2. Create a new issue with detailed information
3. Contact the maintainers

## 🔗 Related Resources

- [Laravel Documentation](https://laravel.com/docs)
- [GraphQL Lighthouse Documentation](https://lighthouse-php.com/)
- [Docker Documentation](https://docs.docker.com/)
- [Postman Collection](./E-Commerce-GraphQL-API.postman_collection.json)

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
