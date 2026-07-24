# WP Agent Core - Test Suite Documentation

## Overview

WP Agent Core includes a comprehensive test suite covering:
- Plugin activation and schema creation
- REST API permission enforcement
- Elementor compatibility
- Security controls
- Cron/task queue operations
- Memory management
- Multilingual/RTL functionality

## Requirements

To run the tests, you need:

1. **WordPress Test Suite** - The official WordPress PHPUnit testing framework
2. **MySQL/MariaDB** - Test database
3. **PHP 8.0+** with required extensions (openssl, mysqli, curl)
4. **Composer** (optional, for PHPUnit installation)

## Installation

### Step 1: Install WordPress Test Suite

```bash
# Clone WordPress develop repository
git clone --depth=1 https://github.com/WordPress/wordpress-develop.git /tmp/wordpress-develop

# Navigate to tests directory
cd /tmp/wordpress-develop/tests/phpunit

# Copy test configuration
cp wp-tests-config-sample.php wp-tests-config.php
```

### Step 2: Configure Test Database

Edit `/tmp/wordpress-develop/tests/phpunit/wp-tests-config.php`:

```php
define('ABSPATH', '/tmp/wordpress-develop/src/');
define('DB_NAME', 'wp_agent_test');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_HOST', 'localhost');
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');
```

Create the test database:

```bash
mysql -e "CREATE DATABASE wp_agent_test;"
```

### Step 3: Set Environment Variable

```bash
export WP_TESTS_DIR=/tmp/wordpress-develop/tests/phpunit
```

Or add to your `.bashrc` or `.zshrc`:

```bash
echo 'export WP_TESTS_DIR=/tmp/wordpress-develop/tests/phpunit' >> ~/.bashrc
source ~/.bashrc
```

### Step 4: Install PHPUnit

```bash
# Using Composer (recommended)
cd /path/to/wp-agent-core
composer require --dev phpunit/phpunit ^9.0

# Or use global installation
composer global require phpunit/phpunit ^9.0
```

## Running Tests

### Run All Tests

```bash
cd /path/to/wp-agent-core
phpunit
```

### Run Specific Test File

```bash
phpunit tests/unit/test-activation.php
```

### Run Specific Test Class

```bash
phpunit --filter WP_Agent_Core_Activation_Test
```

### Run Specific Test Method

```bash
phpunit --filter test_activation_creates_tables
```

### Run with Coverage Report

```bash
phpunit --coverage-html ./coverage-report
```

### Run with Verbose Output

```bash
phpunit -v
```

## Test Structure

```
tests/
├── bootstrap.php              # Test bootstrap and base classes
├── unit/                      # Unit tests
│   ├── test-activation.php    # Activation/deactivation/uninstall tests
│   ├── test-elementor-skill.php # Elementor compatibility tests
│   └── ...
├── integration/               # Integration tests
│   └── ...
├── rest/                      # REST API tests
│   ├── test-permissions.php   # Permission enforcement tests
│   └── ...
└── fixtures/                  # Test fixtures and mock data
    └── ...
```

## Test Categories

### Unit Tests (`tests/unit/`)

Test individual components in isolation:
- Plugin activation logic
- Schema creation
- Option defaults
- Skill interfaces
- Provider abstractions

### Integration Tests (`tests/integration/`)

Test component interactions:
- Gateway → Runtime → Skills flow
- Database operations
- Cron execution
- Memory persistence

### REST API Tests (`tests/rest/`)

Test REST endpoints:
- Authentication/authorization
- Request validation
- Response formatting
- Error handling

## Writing New Tests

### Basic Test Structure

```php
<?php
require_once dirname(__DIR__) . '/bootstrap.php';

class My_New_Test extends WP_Agent_Core_Test_Case {
    
    public function test_something() {
        // Arrange
        $expected = 'value';
        
        // Act
        $result = some_function();
        
        // Assert
        $this->assertEquals($expected, $result);
    }
}
```

### Using Mock Providers

```php
public function test_with_mock_provider() {
    $mock_provider = new WP_Agent_Core_Mock_Provider();
    $mock_provider->set_responses(array(
        array('content' => 'Mock response 1', 'role' => 'assistant'),
        array('content' => 'Mock response 2', 'role' => 'assistant')
    ));
    
    // Use mock provider in test
    // ...
}
```

### Testing with Different User Roles

```php
public function test_with_subscriber() {
    wp_set_current_user($this->subscriber_user_id);
    // Test subscriber permissions
}

public function test_with_admin() {
    wp_set_current_user($this->admin_user_id);
    // Test admin capabilities
}
```

## Continuous Integration

### GitHub Actions Example

```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_ROOT_PASSWORD: root
          MYSQL_DATABASE: wp_agent_test
        ports:
          - 3306:3306
        options: --health-cmd="mysqladmin ping" --health-interval=10s --health-timeout=5s --health-retries=3
    
    steps:
      - uses: actions/checkout@v3
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.0'
          extensions: mysqli, openssl, curl
          tools: composer:v2
      
      - name: Install WordPress Test Suite
        run: |
          git clone --depth=1 https://github.com/WordPress/wordpress-develop.git /tmp/wordpress-develop
          cp /tmp/wordpress-develop/wp-tests-config-sample.php /tmp/wordpress-develop/wp-tests-config.php
          
      - name: Configure Tests
        run: |
          sed -i "s/youremptytestdbnamehere/wp_agent_test/" /tmp/wordpress-develop/wp-tests-config.php
          sed -i "s/yourusernamehere/root/" /tmp/wordpress-develop/wp-tests-config.php
          sed -i "s/yourpasswordhere/root/" /tmp/wordpress-develop/wp-tests-config.php
          
      - name: Install Dependencies
        run: composer install --no-interaction
        
      - name: Run Tests
        run: phpunit
        env:
          WP_TESTS_DIR: /tmp/wordpress-develop/tests/phpunit
```

## Troubleshooting

### Common Issues

**"WordPress test suite not found"**
- Ensure `WP_TESTS_DIR` environment variable is set correctly
- Verify the path contains `includes/bootstrap.php`

**"Cannot connect to database"**
- Check database credentials in `wp-tests-config.php`
- Ensure MySQL service is running
- Verify test database exists

**"Class not found" errors**
- Ensure `bootstrap.php` is loaded first
- Check that plugin files are in correct locations

**Tests fail on clean WordPress**
- Some tests may require specific plugins (e.g., Elementor)
- Use `$this->markTestSkipped()` for conditional tests

## Best Practices

1. **Isolation**: Each test should be independent and not rely on other tests
2. **Cleanup**: Always clean up after tests (users, posts, options, tables)
3. **Determinism**: Use mock providers for predictable AI responses
4. **Coverage**: Test both success and failure paths
5. **Documentation**: Document what each test verifies

## Additional Resources

- [WordPress PHPUnit Testing](https://developer.wordpress.org/plugins/testing/)
- [PHPUnit Documentation](https://phpunit.de/manual/current/en/)
- [WordPress Test Suite GitHub](https://github.com/WordPress/wordpress-develop)

---

For questions or issues with the test suite, please open an issue on GitHub.
