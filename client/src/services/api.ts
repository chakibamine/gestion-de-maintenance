import axios, { AxiosResponse } from 'axios';

// Configure axios defaults
const API_BASE_URL = 'http://localhost:8000/api';

axios.defaults.baseURL = API_BASE_URL;
axios.defaults.headers.common['Content-Type'] = 'application/json';

// Request interceptor to add auth token
axios.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('jwt_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Response interceptor to handle auth errors
axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('jwt_token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

// Generic API response interface
export interface ApiResponse<T = any> {
  success: boolean;
  data: T;
  message: string;
}

// Paginated response interface
export interface PaginatedResponse<T = any> {
  current_page: number;
  data: T[];
  first_page_url: string;
  from: number;
  last_page: number;
  last_page_url: string;
  links: any[];
  next_page_url: string | null;
  path: string;
  per_page: number;
  prev_page_url: string | null;
  to: number;
  total: number;
}

// API response with paginated data
export interface ApiPaginatedResponse<T = any> {
  success: boolean;
  data: PaginatedResponse<T>;
  message?: string;
}

// Base API service class
export class ApiService {
  protected async get<T>(url: string, params?: any): Promise<ApiResponse<T>> {
    try {
      const response: AxiosResponse<ApiResponse<T>> = await axios.get(url, { params });
      return response.data;
    } catch (error: any) {
      // Better error handling for business logic errors
      if (error.response?.status === 400 && error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else if (error.response?.status === 404) {
        throw new Error('Resource not found');
      } else if (error.response?.status === 401) {
        throw new Error('Unauthorized access');
      } else if (error.response?.status === 403) {
        throw new Error('Access forbidden');
      } else if (error.response?.status >= 500) {
        throw new Error('Server error occurred');
      } else {
        throw new Error('An error occurred');
      }
    }
  }

  protected async post<T>(url: string, data?: any): Promise<ApiResponse<T>> {
    try {
      const response: AxiosResponse<ApiResponse<T>> = await axios.post(url, data);
      return response.data;
    } catch (error: any) {
      // Better error handling for business logic errors
      if (error.response?.status === 400 && error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else if (error.response?.status === 404) {
        throw new Error('Resource not found');
      } else if (error.response?.status === 401) {
        throw new Error('Unauthorized access');
      } else if (error.response?.status === 403) {
        throw new Error('Access forbidden');
      } else if (error.response?.status >= 500) {
        throw new Error('Server error occurred');
      } else {
        throw new Error('An error occurred');
      }
    }
  }

  protected async put<T>(url: string, data?: any): Promise<ApiResponse<T>> {
    try {
      const response: AxiosResponse<ApiResponse<T>> = await axios.put(url, data);
      return response.data;
    } catch (error: any) {
      // Better error handling for business logic errors
      if (error.response?.status === 400 && error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else if (error.response?.status === 404) {
        throw new Error('Resource not found');
      } else if (error.response?.status === 401) {
        throw new Error('Unauthorized access');
      } else if (error.response?.status === 403) {
        throw new Error('Access forbidden');
      } else if (error.response?.status >= 500) {
        throw new Error('Server error occurred');
      } else {
        throw new Error('An error occurred');
      }
    }
  }

  protected async delete<T>(url: string): Promise<ApiResponse<T>> {
    try {
      const response: AxiosResponse<ApiResponse<T>> = await axios.delete(url);
      return response.data;
    } catch (error: any) {
      // Better error handling for business logic errors
      if (error.response?.status === 400 && error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('An error occurred');
      }
    }
  }
}

// Auth service
export class AuthService extends ApiService {
  async login(email: string, password: string): Promise<ApiResponse<{ access_token: string }>> {
    return this.post<{ access_token: string }>('/login', { email, password });
  }

  async logout(): Promise<void> {
    localStorage.removeItem('jwt_token');
  }
}

// Dashboard service
export class DashboardService extends ApiService {
  async getDashboardData(): Promise<ApiResponse<any>> {
    return this.get('/maintenance/dashboard');
  }

  async getStatistics(): Promise<ApiResponse<any>> {
    return this.get('/maintenance/dashboard/stats');
  }

  async getEquipmentStatus(): Promise<ApiResponse<any>> {
    return this.get('/maintenance/dashboard/equipment-status');
  }

  async getMaintenanceSchedule(): Promise<ApiResponse<any>> {
    return this.get('/maintenance/dashboard/maintenance-schedule');
  }

  async getMTTRByZone(): Promise<ApiResponse<any>> {
    return this.get('/maintenance/dashboard/mttr-by-zone');
  }
}

// Zone service
export class ZoneService extends ApiService {
  async getZones(params?: any): Promise<ApiResponse<any[]>> {
    return this.get('/maintenance/zones', params);
  }

  async getZone(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/zones/${id}`);
  }

  async createZone(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/zones', data);
  }

  async updateZone(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/zones/${id}`, data);
  }

  async deleteZone(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/zones/${id}`);
  }
}

// Atelier service
export class AtelierService extends ApiService {
  async getAteliers(params?: any): Promise<ApiResponse<any[]>> {
    return this.get('/maintenance/ateliers', params);
  }

  async getAtelier(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/ateliers/${id}`);
  }

  async createAtelier(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/ateliers', data);
  }

  async updateAtelier(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/ateliers/${id}`, data);
  }

  async deleteAtelier(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/ateliers/${id}`);
  }

  async uploadAteliers(file: File): Promise<ApiResponse<any>> {
    const formData = new FormData();
    formData.append('excel_file', file);
    
    try {
      const response = await axios.post('/maintenance/ateliers/upload-excel', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    } catch (error: any) {
      if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('Upload failed');
      }
    }
  }
}

// Equipment service
export class EquipmentService extends ApiService {
  async getEquipements(params?: any): Promise<ApiResponse<any[]>> {
    return this.get('/maintenance/equipements', params);
  }

  async getEquipement(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/equipements/${id}`);
  }

  async createEquipement(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/equipements', data);
  }

  async updateEquipement(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/equipements/${id}`, data);
  }

  async deleteEquipement(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/equipements/${id}`);
  }

  async uploadEquipements(file: File): Promise<ApiResponse<any>> {
    const formData = new FormData();
    formData.append('excel_file', file);
    
    try {
      const response = await axios.post('/maintenance/equipements/upload-excel', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    } catch (error: any) {
      if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('Upload failed');
      }
    }
  }
}



// Intervention service
export class InterventionService extends ApiService {
  async getInterventions(params?: any): Promise<ApiPaginatedResponse<any>> {
    return this.get('/maintenance/interventions', params);
  }

  async getIntervention(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/interventions/${id}`);
  }

  async createIntervention(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/interventions', data);
  }

  async updateIntervention(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/interventions/${id}`, data);
  }

  async deleteIntervention(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/interventions/${id}`);
  }

  async uploadInterventions(file: File): Promise<ApiResponse<any>> {
    const formData = new FormData();
    formData.append('excel_file', file);
    
    try {
      const response = await axios.post('/maintenance/interventions/upload-excel', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    } catch (error: any) {
      if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('Upload failed');
      }
    }
  }
}

// Employee service
export class EmployeeService extends ApiService {
  async getEmployes(params?: any): Promise<ApiPaginatedResponse<any>> {
    return this.get('/maintenance/employees', params);
  }

  async getEmploye(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/employees/${id}`);
  }

  async createEmploye(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/employees', data);
  }

  async updateEmploye(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/employees/${id}`, data);
  }

  async deleteEmploye(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/employees/${id}`);
  }

  async uploadEmployees(file: File): Promise<ApiResponse<any>> {
    const formData = new FormData();
    formData.append('excel_file', file);
    
    try {
      const response = await axios.post('/maintenance/employees/upload-excel', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    } catch (error: any) {
      if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('Upload failed');
      }
    }
  }
}

// OT service
export class OTService extends ApiService {
  async getOTs(params?: any): Promise<ApiPaginatedResponse<any>> {
    return this.get('/maintenance/ots', params);
  }

  async getOT(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/ots/${id}`);
  }

  async createOT(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/ots', data);
  }

  async updateOT(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/ots/${id}`, data);
  }

  async deleteOT(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/ots/${id}`);
  }

  async uploadOTs(file: File): Promise<ApiResponse<any>> {
    const formData = new FormData();
    formData.append('excel_file', file);
    
    try {
      const response = await axios.post('/maintenance/ots/upload-excel', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    } catch (error: any) {
      if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('Upload failed');
      }
    }
  }
}

// Famille service
export class FamilleService extends ApiService {
  async getFamilles(params?: any): Promise<ApiPaginatedResponse<any>> {
    return this.get('/maintenance/familles', params);
  }

  async getFamille(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/familles/${id}`);
  }

  async createFamille(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/familles', data);
  }

  async updateFamille(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/familles/${id}`, data);
  }

  async deleteFamille(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/familles/${id}`);
  }

  async uploadFamilles(file: File): Promise<ApiResponse<any>> {
    const formData = new FormData();
    formData.append('excel_file', file);
    
    try {
      const response = await axios.post('/maintenance/familles/upload-excel', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    } catch (error: any) {
      if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('Upload failed');
      }
    }
  }
}

// EmployeCharge service
export class EmployeChargeService extends ApiService {
  async getEmployeCharges(params?: any): Promise<ApiPaginatedResponse<any>> {
    return this.get('/maintenance/employee-charges', params);
  }

  async getEmployeCharge(id: string): Promise<ApiResponse<any>> {
    return this.get(`/maintenance/employee-charges/${id}`);
  }

  async createEmployeCharge(data: any): Promise<ApiResponse<any>> {
    return this.post('/maintenance/employee-charges', data);
  }

  async updateEmployeCharge(id: string, data: any): Promise<ApiResponse<any>> {
    return this.put(`/maintenance/employee-charges/${id}`, data);
  }

  async deleteEmployeCharge(id: string): Promise<ApiResponse<any>> {
    return this.delete(`/maintenance/employee-charges/${id}`);
  }

  async uploadEmployeCharges(file: File): Promise<ApiResponse<any>> {
    const formData = new FormData();
    formData.append('excel_file', file);
    
    try {
      const response = await axios.post('/maintenance/employee-charges/upload-excel', formData, {
        headers: {
          'Content-Type': 'multipart/form-data',
        },
      });
      return response.data;
    } catch (error: any) {
      if (error.response?.data?.message) {
        throw new Error(error.response.data.message);
      } else {
        throw new Error('Upload failed');
      }
    }
  }
}

// Export all services
export const authService = new AuthService();
export const dashboardService = new DashboardService();
export const zoneService = new ZoneService();
export const atelierService = new AtelierService();
export const equipmentService = new EquipmentService();
export const interventionService = new InterventionService();
export const employeeService = new EmployeeService();
export const otService = new OTService();
export const familleService = new FamilleService();
export const employeChargeService = new EmployeChargeService();
