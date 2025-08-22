The Hotels Network: PHP Challenge Breakdown
===========================================


My Approach: Building for Scale
-------------------------------

The challenge asks for a simple API, but a company like The Hotels Network operates at a significant scale. With that in mind, I chose to build a solution that, while fulfilling the basic requirements, is architected with production-readiness in mind. My goal was to showcase my understanding of building robust system within the limited time of the challenge.

To achieve this, I based my solution on a few key architectural patterns:

*   **Domain-Driven Design (DDD):** I focused on modeling the "hotel" domain (Hotels, Rooms, Reservations) with rich business logic encapsulated within the domain entities. This keeps the core logic clean and separate from framework concerns.

*   **Command Query Separation (CQS):** The application separates "writes" (Commands, like making a reservation) from "reads" (Queries, like fetching hotel data). Commands don't return data, queries don't modify state. This separation allows for optimizing each path independently with specialized query handlers and read models. I chose CQS over full CQRS because the challenge's scale doesn't justify separate data stores - the complexity overhead would outweigh the benefits for this domain size.

*   **Event-Driven Architecture:** When a key business event happens, like a reservation being created, the system dispatches a ReservationCreatedEvent. This provides the foundation for decoupled processing, though in the current implementation, the event is primarily used for logging and audit purposes.

Key Design & Business Logic Decisions
-------------------------------------

Here are some specific choices I made when modeling the problem.

#### 1\. The Booking Flow

Instead of booking specific room IDs (e.g., "Room 101"), the API books by room _type_ and quantity.

**API Request Body:**
```json
{
  "user_id": "user-uuid-1234",
  "check_in": "2025-10-20", 
  "check_out": "2025-10-25",
  "rooms": [
    {"room_type": "standard", "room_count": 2, "guest_count": 1},
    {"room_type": "suite", "room_count": 1, "guest_count": 2}
  ]
}
```

This better reflects how customers book hotels. They choose a "deluxe" or "standard," not a specific room number. This approach simplifies the user experience and gives the system flexibility in assigning the actual physical rooms.

#### 2\. Production-Ready Persistence

The requirements allowed for in-memory data, but I opted for **PostgreSQL with the implementation in Doctrine ORM**.

**Rationale:**

*   It enables more realistic business logic, such as robust conflict detection for reservations to prevent double-bookings.

*   The provided Docker setup ensures you can run the project with a consistent database environment effortlessly.


#### 3\. Comprehensive Business Rules Implementation

A hotel's booking logic is more than just checking dates. I embedded sophisticated business rules into the domain model to demonstrate enterprise-level validation:

**Room Type Business Rules:**
*   **Standard rooms:** Minimum 1 night stay, flexible guest capacity
*   **Deluxe rooms:** Minimum 2 nights stay, enhanced capacity limits  
*   **Suite rooms:** Minimum 2 nights stay, maximum 4 guests total

**Booking Process Validation:**
*   **Date Integrity:** Check-in before check-out, future dates only, proper period validation
*   **Conflict Prevention:** Sophisticated overlap detection prevents double-booking of specific rooms
*   **Multi-room Transactions:** Single API call can book multiple rooms of different types atomically
*   **Capacity Management:** Guest count validation considers room type limits and total occupancy

**Domain-Driven Validation:**
*   **Type-safe Operations:** Value objects prevent invalid states throughout the system lifecycle
*   **Price Precision:** Monetary amounts stored as integer cents to avoid floating-point issues
*   **Room Assignment:** Intelligent assignment by type rather than requiring specific room selection
*   **User Flexibility:** String-based user IDs without requiring separate user entity management

These rules demonstrate how rich domain models can encapsulate complex business logic while maintaining data integrity and providing a robust foundation for future enhancements.

Implementation Walkthrough
--------------------------

#### GET /api/hotels/{hotelId} — Fetching Hotel Details

*   **Flow:** This follows a simple query path. The controller receives the request, calls a dedicated query handler, which fetches the Hotel entity and its associated Rooms from the database.

*   **Key Detail:** Room prices are stored as integer cents to avoid floating-point precision issues.


#### POST /api/hotels/{hotelId}/reservations — Creating a Reservation

This is a command-driven endpoint and the most complex part of the system.

1.  **Validation:** The incoming request is validated to ensure dates are correct and all required fields are present.

2.  **Command:** A CreateReservationCommand is dispatched.

3.  **Handler:** The command handler orchestrates the process:

    *   It validates business rules using `ReservationEligibilityService` (minimum stays, guest limits).

    *   It fetches available rooms for the requested hotel and date range.

    *   It uses `RoomAvailabilityValidator` to assign specific rooms and validate availability.

    *   If all validations pass, it creates and persists the Reservation entities.

4.  **Event:** Upon successful persistence, it dispatches a ReservationCreatedEvent with the details of the new booking.


#### GET /api/hotels/{hotelId}/metrics — Getting User Metrics

*   **Flow:** This endpoint uses a dedicated read model that queries the reservations table to calculate unique users on-demand.

*   **Architecture:** While I've implemented the foundation for event-driven metrics (with ReservationCreatedEvent), the current implementation calculates metrics synchronously when requested. I use a dedicated read model (`HotelUserMetricsReadModel`) rather than the repository to optimize these queries and separate concerns between domain operations and reporting. If performance becomes an issue with high traffic, I can easily implement projected metrics that are updated asynchronously via the existing event system.

*   **Response:** The response is formatted as specified in hotel_users.json.


Testing Strategy
----------------

My testing approach focuses on the core business logic with **66 tests** using test doubles and an outside-in methodology that tests **behavior over interactions** - verifying what the system does rather than how it does it.

*   **Domain Tests (Unit):** These verify business rules within entities and value objects (e.g., reservation date validation, room type constraints). They're fast with no external dependencies.

*   **Application Tests (Isolated):** Command and query handlers are tested using **test doubles** like `HotelRepositoryFake`, `EventBusSpy`, and `HotelUserMetricsReadModelSpy`. This isolates the application layer from infrastructure concerns while ensuring proper interaction contracts.

*   **Test Builders Pattern:** I use builders like `HotelBuilder` and `HotelUserMetricsDataBuilder` for readable test data creation.

Domain Model Overview
---------------------

Here's how I've structured the core domain components:

### Aggregate Roots
- **Hotel**: Manages rooms collection and enforces hotel-level business rules
- **Reservation**: Handles booking lifecycle and emits domain events

### Entities  
- **Room**: Encapsulates room-specific data and pricing (belongs to Hotel aggregate)

### Value Objects
- **IDs**: `HotelId`, `RoomId`, `ReservationId` - Type-safe identifiers
- **Business Concepts**: `RoomType`, `MoneyAmount`, `ReservationPeriod`
- **Domain Models**: `ReservationItem`, `ReservationRoom`, `HotelName` - Complex business objects with validation

*Note: Some properties (like city, country) remain as primitives since they have no business rules currently - they can be evolved into VOs when validation requirements emerge.*

### Domain Services
- **ReservationEligibilityService**: Validates room type business rules (minimum stays, guest limits)
- **RoomAvailabilityValidator**: Handles room assignment and conflict detection

### Repositories (Interface + Implementation)
- **HotelRepository**: Hotel and room data access
- **ReservationRepository**: Reservation persistence and querying

### Read Models (CQS Query Side)
- **HotelUserMetricsReadModel**: Optimized metrics calculations
- **RoomAvailabilityReadModel**: Fast room availability queries

This structure keeps business logic in the domain layer while providing clean interfaces for data access and query optimization.

Technology Stack Choices
------------------------

*   **PHP 8.4 / Symfony 7.3:** A modern, robust, and well-supported framework ideal for building APIs and implementing DDD/CQS patterns.

*   **PostgreSQL 16:** A powerful and reliable open-source relational database.

*   **Doctrine ORM:** A mature and powerful ORM that integrates seamlessly with Symfony and simplifies database interactions.

*   **Docker:** For easy and consistent setup of the development and testing environment.


Beyond the Challenge: Future Improvements
-----------------------------------------

This project provides a solid foundation, but for a real production environment, I would consider the following next steps:

#### Immediate Enhancements

*   **Authentication & Authorization:** Secure the endpoints, likely with JWT, to ensure only authenticated users can make bookings and that a user can only view their own data.

*   **Enhanced Error Handling:** While basic structured logging is already in place, I would implement more comprehensive error handling strategies and detailed observability metrics for production monitoring.

*   **Integration & E2E Testing:** Add database integration tests and full HTTP request/response cycle tests to complement the current isolated unit tests.

*   **Test Mothers Pattern:** Evolve the current test builders into test mothers to eliminate hardcoded values and provide more realistic default test data.


#### Scaling & Performance

*   **Asynchronous Event Processing:** In the current setup, events are handled synchronously. I would introduce a message broker like **RabbitMQ** to process events (like updating metrics or sending confirmation emails) asynchronously.

*   **Event-Driven Projections:** Leverage the existing event infrastructure to build materialized views and projections that are updated asynchronously, eliminating the need for real-time calculations on read-heavy endpoints.
