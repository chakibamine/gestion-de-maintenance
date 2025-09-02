# Maintenance Management System - React Client

This is the React frontend for the Maintenance Management System, built with TypeScript and Material-UI.

## Features

- **Authentication**: JWT-based login system with role-based access control
- **Responsive Design**: Material-UI based interface that works on all devices
- **Dashboard**: Overview of maintenance statistics and activities
- **Navigation**: Sidebar navigation with mobile support
- **TypeScript**: Full TypeScript support for better development experience

## Prerequisites

- Node.js (version 16 or higher)
- npm or yarn
- Backend Laravel API running on `http://localhost:8000`

## Installation

1. Install dependencies:
```bash
npm install
```

2. Start the development server:
```bash
npm start
```

The application will open in your browser at `http://localhost:3000`.

## Available Scripts

- `npm start` - Starts the development server
- `npm run build` - Builds the app for production
- `npm test` - Runs the test suite
- `npm run eject` - Ejects from Create React App (not recommended)

## Project Structure

```
src/
├── components/          # Reusable UI components
│   └── Layout/         # Main layout with navigation
├── contexts/           # React contexts (Auth, etc.)
├── pages/              # Page components
│   ├── Dashboard/      # Dashboard page
│   ├── Login/          # Login page
│   └── Zones/          # Zones management page
├── services/           # API services
└── App.tsx            # Main application component
```

## Test Accounts

For testing purposes, you can use these accounts:

- **Admin**: `admin@maintenance.com` / `password123`
- **Manager**: `manager@maintenance.com` / `password123`
- **Technicien**: `technicien@maintenance.com` / `password123`

## Backend API

Make sure your Laravel backend is running on `http://localhost:8000` with the following endpoints:

- `POST /api/login` - User authentication
- `GET /api/maintenance/dashboard` - Dashboard data
- `GET /api/maintenance/zones` - Zones data
- And other maintenance-related endpoints

## Technologies Used

- **React 18** - Frontend framework
- **TypeScript** - Type safety
- **Material-UI (MUI)** - UI component library
- **React Router** - Client-side routing
- **Axios** - HTTP client
- **JWT Decode** - JWT token handling

## Development

The application uses:
- **Create React App** for project setup
- **Material-UI** for consistent design
- **TypeScript** for type safety
- **React Context** for state management

## Building for Production

To create a production build:

```bash
npm run build
```

This will create an optimized build in the `build/` folder.

## Troubleshooting

If you encounter issues:

1. Make sure the backend API is running
2. Check that all dependencies are installed
3. Verify the API base URL in `src/services/api.ts`
4. Check browser console for any error messages

## Contributing

1. Follow the existing code structure
2. Use TypeScript for all new components
3. Follow Material-UI design patterns
4. Test your changes before committing
