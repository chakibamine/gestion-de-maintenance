import React, { useState, useEffect } from 'react';
import {
  Box,
  Typography,
  Paper,
  Button,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  IconButton,
  Dialog,
  DialogTitle,
  DialogContent,
  DialogActions,
  TextField,
  Alert,
  CircularProgress,
  Chip,
  Select,
  MenuItem,
  FormControl,
  InputLabel,
  Input,
  FormHelperText
} from '@mui/material';
import {
  People as EmployeeIcon,
  Add as AddIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Upload as UploadIcon
} from '@mui/icons-material';
import { employeeService } from '../../services/api';

interface Employee {
  MATRICULE: string;
  MAT_RH: string;
  DESC_EMP: string;
  DATE_EMBAUCHE: string;
  DATE_FIN: string;
  RESSOURCE: string;
  STATU: boolean;
}

const Employes: React.FC = () => {
  const [employees, setEmployees] = useState<Employee[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [openDialog, setOpenDialog] = useState(false);
  const [editingEmployee, setEditingEmployee] = useState<Employee | null>(null);
  const [formData, setFormData] = useState({
    MATRICULE: '',
    MAT_RH: '',
    DESC_EMP: '',
    DATE_EMBAUCHE: '',
    DATE_FIN: '',
    RESSOURCE: '',
    STATU: true
  });

  // Upload state
  const [uploadDialogOpen, setUploadDialogOpen] = useState(false);
  const [uploadFile, setUploadFile] = useState<File | null>(null);
  const [uploading, setUploading] = useState(false);
  const [uploadError, setUploadError] = useState('');
  const [uploadSuccess, setUploadSuccess] = useState('');

  useEffect(() => {
    fetchEmployees();
  }, []);

  const fetchEmployees = async () => {
    try {
      setLoading(true);
      const response = await employeeService.getEmployes();
      // Handle paginated response: response.data.data contains the actual array
      if (response.data && (response.data as any).data && Array.isArray((response.data as any).data)) {
        setEmployees((response.data as any).data);
      } else if (Array.isArray(response.data)) {
        // Fallback for non-paginated response
        setEmployees(response.data);
      } else {
        console.warn('Unexpected employees response format:', response);
        setEmployees([]);
      }
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des employés');
      setEmployees([]);
    } finally {
      setLoading(false);
    }
  };

  const handleOpenDialog = (employee?: Employee) => {
    if (employee) {
      setEditingEmployee(employee);
      setFormData({
        MATRICULE: employee.MATRICULE,
        MAT_RH: employee.MAT_RH,
        DESC_EMP: employee.DESC_EMP,
        DATE_EMBAUCHE: employee.DATE_EMBAUCHE,
        DATE_FIN: employee.DATE_FIN,
        RESSOURCE: employee.RESSOURCE,
        STATU: employee.STATU
      });
    } else {
      setEditingEmployee(null);
      setFormData({
        MATRICULE: '',
        MAT_RH: '',
        DESC_EMP: '',
        DATE_EMBAUCHE: '',
        DATE_FIN: '',
        RESSOURCE: '',
        STATU: true
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingEmployee(null);
    setFormData({
      MATRICULE: '',
      MAT_RH: '',
      DESC_EMP: '',
      DATE_EMBAUCHE: '',
      DATE_FIN: '',
      RESSOURCE: '',
      STATU: true
    });
  };

  const handleSubmit = async () => {
    try {
      if (editingEmployee) {
        await employeeService.updateEmploye(editingEmployee.MATRICULE, formData);
      } else {
        await employeeService.createEmploye(formData);
      }
      handleCloseDialog();
      fetchEmployees();
    } catch (err: any) {
      setError(err.message || 'Erreur lors de la sauvegarde');
    }
  };

  const handleDelete = async (id: string) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')) {
      try {
        await employeeService.deleteEmploye(id);
        fetchEmployees();
      } catch (err: any) {
        setError(err.message || 'Erreur lors de la suppression');
      }
    }
  };

  const handleFileUpload = async () => {
    if (!uploadFile) {
      setUploadError('Veuillez sélectionner un fichier');
      return;
    }

    try {
      setUploading(true);
      setUploadError('');
      setUploadSuccess('');

      const response = await employeeService.uploadEmployees(uploadFile);
      
      if (response.success) {
        setUploadSuccess(`Import réussi: ${response.data.imported} employés importés, ${response.data.updated} mis à jour`);
        setUploadFile(null);
        // Refresh the employees list
        fetchEmployees();
      } else {
        setUploadError(response.message || 'Erreur lors de l\'import');
      }
    } catch (err: any) {
      setUploadError(err.message || 'Erreur lors de l\'upload');
    } finally {
      setUploading(false);
    }
  };

  const handleFileChange = (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0];
    if (file) {
      setUploadFile(file);
      setUploadError('');
    }
  };

  const handleCloseUploadDialog = () => {
    setUploadDialogOpen(false);
    setUploadFile(null);
    setUploadError('');
    setUploadSuccess('');
  };

  if (loading) {
    return (
      <Box display="flex" justifyContent="center" alignItems="center" minHeight="400px">
        <CircularProgress />
      </Box>
    );
  }

  return (
    <Box>
      <Box display="flex" alignItems="center" justifyContent="space-between" mb={3}>
        <Box display="flex" alignItems="center">
          <EmployeeIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
          <Typography variant="h4" component="h1">
            Gestion des Employés
          </Typography>
        </Box>
        <Box display="flex" gap={2}>
          <Button
            variant="outlined"
            startIcon={<UploadIcon />}
            onClick={() => setUploadDialogOpen(true)}
          >
            Importer CSV
          </Button>
          <Button
            variant="contained"
            startIcon={<AddIcon />}
            onClick={() => handleOpenDialog()}
          >
            Nouvel Employé
          </Button>
        </Box>
      </Box>

      {error && (
        <Alert severity="error" sx={{ mb: 2 }}>
          {error}
        </Alert>
      )}

      <Paper>
        <TableContainer>
          <Table>
            <TableHead>
              <TableRow>
                <TableCell>Matricule</TableCell>
                <TableCell>Mat. RH</TableCell>
                <TableCell>Description</TableCell>
                <TableCell>Date Embauche</TableCell>
                <TableCell>Date Fin</TableCell>
                <TableCell>Ressource</TableCell>
                <TableCell>Statut</TableCell>
                <TableCell>Actions</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {employees.map((employee) => (
                <TableRow key={employee.MATRICULE}>
                  <TableCell>{employee.MATRICULE}</TableCell>
                  <TableCell>{employee.MAT_RH}</TableCell>
                  <TableCell>{employee.DESC_EMP}</TableCell>
                  <TableCell>{employee.DATE_EMBAUCHE}</TableCell>
                  <TableCell>{employee.DATE_FIN || '-'}</TableCell>
                  <TableCell>{employee.RESSOURCE}</TableCell>
                  <TableCell>
                    <Chip
                      label={employee.STATU ? 'Actif' : 'Inactif'}
                      color={employee.STATU ? 'success' : 'error'}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(employee)}
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      color="error"
                      onClick={() => handleDelete(employee.MATRICULE)}
                    >
                      <DeleteIcon />
                    </IconButton>
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </Paper>

      <Dialog open={openDialog} onClose={handleCloseDialog} maxWidth="md" fullWidth>
        <DialogTitle>
          {editingEmployee ? 'Modifier l\'Employé' : 'Nouvel Employé'}
        </DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Matricule"
                value={formData.MATRICULE}
                onChange={(e) => setFormData({ ...formData, MATRICULE: e.target.value })}
              />
              <TextField
                fullWidth
                label="Mat. RH"
                value={formData.MAT_RH}
                onChange={(e) => setFormData({ ...formData, MAT_RH: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Description"
                value={formData.DESC_EMP}
                onChange={(e) => setFormData({ ...formData, DESC_EMP: e.target.value })}
                multiline
                rows={2}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Date d'Embauche"
                type="date"
                value={formData.DATE_EMBAUCHE}
                onChange={(e) => setFormData({ ...formData, DATE_EMBAUCHE: e.target.value })}
                InputLabelProps={{ shrink: true }}
              />
              <TextField
                fullWidth
                label="Date de Fin"
                type="date"
                value={formData.DATE_FIN}
                onChange={(e) => setFormData({ ...formData, DATE_FIN: e.target.value })}
                InputLabelProps={{ shrink: true }}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Ressource"
                value={formData.RESSOURCE}
                onChange={(e) => setFormData({ ...formData, RESSOURCE: e.target.value })}
              />
              <FormControl fullWidth>
                <InputLabel>Statut</InputLabel>
                <Select
                  value={formData.STATU.toString()}
                  label="Statut"
                  onChange={(e) => setFormData({ ...formData, STATU: e.target.value === 'true' })}
                >
                  <MenuItem value="true">Actif</MenuItem>
                  <MenuItem value="false">Inactif</MenuItem>
                </Select>
              </FormControl>
            </Box>

          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingEmployee ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>

      {/* Upload Dialog */}
      <Dialog open={uploadDialogOpen} onClose={handleCloseUploadDialog} maxWidth="sm" fullWidth>
        <DialogTitle>Importer des Employés depuis un fichier CSV</DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Typography variant="body2" color="text.secondary" sx={{ mb: 2 }}>
              Format attendu: MATRICULE, MAT_RH, DESC_EMP, DATE_EMBAUCHE, DATE_FIN, RESSOURCE, STATU
            </Typography>
            
            <Box sx={{ mb: 2 }}>
              <Button
                variant="outlined"
                size="small"
                onClick={() => {
                  const link = document.createElement('a');
                  link.href = '/sample_employees.csv';
                  link.download = 'sample_employees.csv';
                  link.click();
                }}
              >
                Télécharger un exemple CSV
              </Button>
            </Box>
            
            <FormControl fullWidth sx={{ mb: 2 }}>
              <Input
                type="file"
                inputProps={{ accept: '.csv,.xlsx,.xls' }}
                onChange={handleFileChange}
              />
              <FormHelperText>
                Formats acceptés: CSV, Excel (.xlsx, .xls). Taille max: 10MB
              </FormHelperText>
            </FormControl>

            {uploadError && (
              <Alert severity="error" sx={{ mb: 2 }}>
                {uploadError}
              </Alert>
            )}

            {uploadSuccess && (
              <Alert severity="success" sx={{ mb: 2 }}>
                {uploadSuccess}
              </Alert>
            )}

            <Typography variant="body2" color="text.secondary">
              <strong>Ressource:</strong> interne, externe, disponible, occupe<br/>
              <strong>Statut:</strong> true/1 (Actif), false/0 (Inactif)<br/>
              <strong>Dates:</strong> Format DD/MM/YYYY, YYYY-MM-DD, ou DD-MM-YYYY<br/>
              <strong>Champs requis:</strong> Matricule, Description, Date d'embauche
            </Typography>
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseUploadDialog}>Annuler</Button>
          <Button 
            onClick={handleFileUpload} 
            variant="contained" 
            disabled={!uploadFile || uploading}
            startIcon={uploading ? <CircularProgress size={20} /> : <UploadIcon />}
          >
            {uploading ? 'Import en cours...' : 'Importer'}
          </Button>
        </DialogActions>
      </Dialog>
    </Box>
  );
};

export default Employes;
