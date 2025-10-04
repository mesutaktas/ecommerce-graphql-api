#!/bin/bash

# Create secrets directory if it doesn't exist
mkdir -p secrets

# Generate secure PostgreSQL password
echo "Generating PostgreSQL password..."
openssl rand -base64 32 > secrets/postgres_password.txt

# Generate secure Redis password
echo "Generating Redis password..."
openssl rand -base64 32 > secrets/redis_password.txt

# Generate Laravel APP_KEY
echo "Generating Laravel APP_KEY..."
php -r "echo 'base64:' . base64_encode(random_bytes(32));" > secrets/app_key.txt

# Generate JWT secret
echo "Generating JWT secret..."
openssl rand -base64 64 > secrets/jwt_secret.txt

# Set proper permissions
chmod 600 secrets/*

echo "All secrets generated successfully!"
echo "Please update your .env.docker file with these values:"
echo "- APP_KEY=$(cat secrets/app_key.txt)"
echo "- DB_PASSWORD=$(cat secrets/postgres_password.txt)"
echo "- REDIS_PASSWORD=$(cat secrets/redis_password.txt)"
echo "- JWT_SECRET=$(cat secrets/jwt_secret.txt)"