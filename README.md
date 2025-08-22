# The Hotels Network - PHP Developer Test

A REST API for hotel reservations built with **Symfony 7.3** implementing **Domain-Driven Design**, **Event-Driven Architecture**, and **CQRS patterns** for The Hotels Network PHP Developer Challenge.

## Quick Start

### Prerequisites
- Docker & Docker Compose
- Make (for development commands)

### Initial Setup
```bash
make setup
```

This command will:
- Build Docker containers with FrankenPHP runtime
- Start PostgreSQL database
- Run database migrations
- Seed sample hotels with rooms
- Make the API available at **http://localhost**
- Go to **http://localhost/api/doc** for API documentation

### Daily Development
```bash
make start
```
Fast start for daily development (builds only if needed)

## API Endpoints

The API provides three main endpoints for hotel reservation management:

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/hotels/{hotelId}` | GET | Get hotel details and available rooms |
| `/api/hotels/{hotelId}/reservations` | POST | Create reservation for multiple rooms |
| `/api/hotels/{hotelId}/metrics` | GET | Get unique users count per hotel |

### 📖 Interactive API Documentation

Visit **http://localhost/api/doc** for complete API documentation with:
- Request/response schemas and examples
- Interactive testing interface  
- Parameter validation details
- Error response codes

## Business Rules

### Room Type Restrictions
- **Standard rooms**: Minimum 1 night stay
- **Deluxe rooms**: Minimum 2 nights stay  
- **Suite rooms**: Minimum 2 nights stay, maximum 4 guests

### Booking Validation
- Reservation dates must be valid (check-in before check-out, future dates)
- Room availability is validated (no overlapping reservations)
- Guest count limits are enforced per room type

## Architecture

Built with **Symfony 7.3**, **PHP 8.4**, and **PostgreSQL** using **Domain-Driven Design**, **Event-Driven Architecture**, and **CQS patterns**.

📋 **For detailed architecture decisions, implementation details, and design rationale, see [CHALLENGE.md](CHALLENGE.md)**

## Development

### Available Commands
```bash
# View all available commands
make help

# Development
make start          # Fast start for daily development
make setup          # Full setup with clean build
make down           # Stop containers
make reset          # Reset everything and start fresh

# Testing & Quality
make test           # Run PHPUnit tests
make coverage       # Run tests with HTML coverage report
make qa             # Run full quality assurance suite
make cs-fix         # Fix code style issues
make phpstan        # Run static analysis

# Database
make migrate        # Run pending migrations
make migrate-diff   # Generate migration from entity changes

# Utilities
make logs           # View container logs
make sh             # Access container shell
```

### API Documentation
Visit **http://localhost/api/doc** for interactive API documentation powered by Nelmio API Doc Bundle.

### Testing
The project includes comprehensive test coverage with:
- **53 passing tests** covering domain, application, and infrastructure layers
- Unit tests for value objects and domain services
- Integration tests for query handlers
- Test doubles and fakes for isolated testing

```bash
make test                    # Run all tests
make coverage               # Generate HTML coverage report
make coverage-text          # Text coverage output
```

### Code Quality
The project enforces high code quality standards:
```bash
make qa           # Full quality check (style, static analysis, tests)
make cs-fix       # Auto-fix code style issues
make phpstan      # Static analysis with PHPStan
make rector       # Automated refactoring suggestions
```

## Sample Data

The `make setup` command seeds the database with sample hotels from major cities:
- **Grand Hotel Barcelona** (Barcelona, Spain) - 5 rooms
- **Luxury Resort Madrid** (Madrid, Spain) - 5 rooms
- **Paris Palace Hotel** (Paris, France) - 5 rooms
- **Berlin Grand Hotel** (Berlin, Germany) - 5 rooms
- **Rome Imperial Hotel** (Rome, Italy) - 5 rooms

Each hotel contains a mix of standard, deluxe, and suite rooms with appropriate pricing.


---

**Built for The Hotels Network PHP Developer Challenge**  
Demonstrating enterprise-level architecture patterns in a hotel reservation domain.
