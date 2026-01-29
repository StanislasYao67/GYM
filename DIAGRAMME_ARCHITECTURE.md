# 📊 Diagrammes d'Architecture

## 🏗️ Architecture Globale

```mermaid
graph TB
    subgraph "Frontend (Vue.js)"
        A[Application Vue.js]
        B[Pinia Stores]
        C[Vue Router]
        D[Components]
    end
    
    subgraph "Backend (Laravel API)"
        E[API Routes]
        F[Controllers]
        G[Models Eloquent]
        H[Middleware]
    end
    
    subgraph "Database"
        I[MySQL Database]
    end
    
    A --> E
    B --> E
    C --> E
    E --> F
    F --> G
    G --> I
    H --> F
```

## 🔐 Flux d'Authentification

```mermaid
sequenceDiagram
    participant U as Utilisateur
    participant F as Frontend Vue
    participant A as API Laravel
    participant D as Database
    
    U->>F: Email + Password
    F->>A: POST /api/login
    A->>D: Vérifier credentials
    D-->>A: User validé
    A->>D: Générer token Sanctum
    D-->>A: Token créé
    A-->>F: Token + User data
    F->>F: Stocker token
    F-->>U: Connexion réussie
```

## 📋 Processus d'Inscription

```mermaid
sequenceDiagram
    participant NU as Nouvel Utilisateur
    participant F as Frontend
    participant A as API Laravel
    participant D as Database
    participant ADM as Admin
    
    NU->>F: Formulaire inscription
    F->>A: POST /api/register
    A->>D: Créer user (status: pending)
    D-->>A: User créé
    A-->>F: Réponse succès
    F-->>NU: "En attente validation"
    
    Note over A,ADM: Notification admin
    
    ADM->>F: Tableau de bord admin
    F->>A: GET /api/admin/users
    A->>D: Users pending
    D-->>A: Liste users
    A-->>F: Users avec status pending
    F-->>ADM: Afficher users à valider
    
    ADM->>F: Valider utilisateur
    F->>A: POST /api/admin/users/{id}/validate
    A->>D: Update status to active
    D-->>A: User validé
    A-->>F: Confirmation
    F-->>ADM: "Utilisateur validé"
```

## 🗓️ Système de Réservation

```mermaid
sequenceDiagram
    participant U as Utilisateur
    participant F as Frontend Calendar
    participant S as Gym Store
    participant A as API Laravel
    participant D as Database
    
    U->>F: Créer réservation
    F->>S: createBooking(data)
    S->>A: POST /api/bookings
    A->>D: Créer booking
    D-->>A: Booking créé
    A-->>S: Booking data
    S->>S: Ajouter aux bookings
    S-->>F: Booking confirmé
    F->>F: Mettre à jour calendrier
    F-->>U: "Réservation confirmée"
```

## 📊 Modèle de Données

```mermaid
erDiagram
    USERS {
        int id PK
        string name
        string email UK
        string password
        enum role
        enum status
        string membership_type
        string phone
        timestamp email_verified_at
        string ban_reason
        timestamp banned_at
        timestamp created_at
        timestamp updated_at
    }
    
    BOOKINGS {
        int id PK
        int user_id FK
        int bookable_id
        string bookable_type
        timestamp start_time
        timestamp end_time
        enum status
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    EQUIPMENT {
        int id PK
        string name
        string type
        int quantity
        enum status
        timestamp last_maintenance
        timestamp created_at
        timestamp updated_at
    }
    
    GYM_CLASSES {
        int id PK
        string name
        text description
        int instructor_id FK
        int max_participants
        int duration
        json schedule
        decimal price
        timestamp created_at
        timestamp updated_at
    }
    
    TRAINERS {
        int id PK
        string name
        string email
        string specialty
        text bio
        decimal hourly_rate
        enum status
        timestamp created_at
        timestamp updated_at
    }
    
    MEMBERSHIPS {
        int id PK
        int user_id FK
        string plan
        string type
        date start_date
        date end_date
        enum status
        decimal price
        timestamp created_at
        timestamp updated_at
    }
    
    USERS ||--o{ BOOKINGS : "has"
    USERS ||--o{ MEMBERSHIPS : "has"
    USERS ||--o{ GYM_CLASSES : "instructs"
    BOOKINGS }o--|| EQUIPMENT : "books"
    BOOKINGS }o--|| GYM_CLASSES : "books"
    BOOKINGS }o--|| TRAINERS : "books"
```

## 🎨 Architecture Frontend Components

```mermaid
graph TD
    A[App.vue] --> B[Router View]
    
    B --> C[Layout Components]
    C --> D[Header.vue]
    C --> E[Sidebar.vue]
    C --> F[Footer.vue]
    
    B --> G[Page Components]
    G --> H[Dashboard.vue]
    G --> I[Calendar.vue]
    G --> J[Profile.vue]
    G --> K[Admin/]
    
    K --> L[Admin/Dashboard.vue]
    K --> M[UserManagement.vue]
    K --> N[StatsView.vue]
    
    H --> O[StatCards.vue]
    H --> P[RecentBookings.vue]
    H --> Q[QuickActions.vue]
    
    I --> R[BookingModal.vue]
    I --> S[CalendarView.vue]
    I --> T[BookingList.vue]
    
    J --> U[ProfileForm.vue]
    J --> V[MembershipInfo.vue]
    J --> W[BookingHistory.vue]
```

## 🗃️ Pinia Stores Architecture

```mermaid
graph LR
    subgraph "Pinia Stores"
        A[auth.js]
        B[admin.js]
        C[gym.js]
        D[notifications.js]
    end
    
    subgraph "État Global"
        E[User State]
        F[Admin Data]
        G[Gym Data]
        H[Notifications]
    end
    
    subgraph "API Calls"
        I[Auth API]
        J[Admin API]
        K[Gym API]
        L[Notification API]
    end
    
    A --> E
    A --> I
    B --> F
    B --> J
    C --> G
    C --> K
    D --> H
    D --> L
```

## 🔌 API Routes Structure

```mermaid
graph TD
    A[API Routes] --> B[Public Routes]
    A --> C[Protected Routes]
    A --> D[Admin Routes]
    
    B --> E[POST /login]
    B --> F[POST /register]
    B --> G[POST /logout]
    
    C --> H[GET /me]
    C --> I[GET /bookings]
    C --> J[POST /bookings]
    C --> K[GET /equipment]
    C --> L[GET /classes]
    
    D --> M[GET /admin/users]
    D --> N[GET /admin/stats]
    D --> O[POST /admin/users/{id}/validate]
    D --> P[POST /admin/users/{id}/ban]
```

## 🔄 Data Flow Architecture

```mermaid
graph TB
    subgraph "Frontend Layer"
        A[Vue Components]
        B[Pinia Stores]
        C[Vue Router]
    end
    
    subgraph "API Layer"
        D[HTTP Requests]
        E[Response Handling]
        F[Error Handling]
    end
    
    subgraph "Backend Layer"
        G[Route Definitions]
        H[Controllers]
        I[Middleware]
        J[Models]
    end
    
    subgraph "Data Layer"
        K[Database]
        L[Cache]
        M[File Storage]
    end
    
    A --> B
    B --> D
    D --> G
    G --> I
    I --> H
    H --> J
    J --> K
    J --> L
    J --> M
    
    K --> J
    L --> J
    M --> J
    
    J --> H
    H --> E
    E --> F
    F --> B
    B --> A
```

## 🛡️ Security Architecture

```mermaid
graph TD
    A[Frontend Request] --> B[CORS Check]
    B --> C[Rate Limiting]
    C --> D[Auth Middleware]
    D --> E[Token Validation]
    E --> F[Role Check]
    F --> G[Permission Check]
    G --> H[Controller]
    H --> I[Input Validation]
    I --> J[Business Logic]
    J --> K[Database Operations]
    K --> L[Response]
    L --> M[Sanitization]
    M --> N[Frontend Response]
    
    subgraph "Security Layers"
        O[CORS Protection]
        P[Rate Limiting]
        Q[JWT/Sanctum Tokens]
        R[Role-Based Access]
        S[Input Validation]
        T[XSS Protection]
        U[SQL Injection Protection]
    end
```

---

*Ces diagrammes illustrent l'architecture complète du système de gestion de gym* 🏋️‍♂️
