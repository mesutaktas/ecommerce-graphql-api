-- Create the laravel user with the correct password
CREATE USER laravel WITH PASSWORD 'Pd0ttkEQqDravZnqwtV2TJ7m8lLzuSdXsGhuLLB6Aq8=';

-- Grant necessary privileges
ALTER USER laravel CREATEDB;
GRANT ALL PRIVILEGES ON DATABASE ecommerce TO laravel;