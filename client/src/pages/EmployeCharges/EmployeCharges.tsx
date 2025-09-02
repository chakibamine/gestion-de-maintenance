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
  PersonAdd as EmployeeChargeIcon,
  Add as AddIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Upload as UploadIcon
} from '@mui/icons-material';
import { employeChargeService } from '../../services/api';

interface EmployeCharge {
  ID: number;
  MATRICULE: string;
  CODE_INTER: string;
  DATE_DEBUT: string;
  DATE_FIN: string;
  HEURES_TRAVAILLEES: number;
  COUT_HORAIRE: number;
  OBSERVATIONS: string;
  STATU: boolean;
}

const EmployeCharges: React.FC = () => {
  const [employeCharges, setEmployeCharges] = useState<EmployeCharge[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [openDialog, setOpenDialog] = useState(false);
  const [editingCharge, setEditingCharge] = useState<EmployeCharge | null>(null);
  const [formData, setFormData] = useState({
    MATRICULE: '',
    CODE_INTER: '',
    DATE_DEBUT: '',
    DATE_FIN: '',
    HEURES_TRAVAILLEES: '',
    COUT_HORAIRE: '',
    OBSERVATIONS: '',
    STATU: true
  });

  // Upload state
  const [uploadDialogOpen, setUploadDialogOpen] = useState(false);
  const [uploadFile, setUploadFile] = useState<File | null>(null);
  const [uploading, setUploading] = useState(false);
  const [uploadError, setUploadError] = useState('');
  const [uploadSuccess, setUploadSuccess] = useState('');

  useEffect(() => {
    fetchEmployeCharges();
  }, []);

  const fetchEmployeCharges = async () => {
    try {
      setLoading(true);
      const response = await employeChargeService.getEmployeCharges();
      // Handle paginated response: response.data.data contains the actual array
      if (response.data && (response.data as any).data && Array.isArray((response.data as any).data)) {
        setEmployeCharges((response.data as any).data);
      } else if (Array.isArray(response.data)) {
        // Fallback for non-paginated response
        setEmployeCharges(response.data);
      } else {
        console.warn('Unexpected employeCharges response format:', response);
        setEmployeCharges([]);
      }
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des charges employés');
      setEmployeCharges([]);
    } finally {
      setLoading(false);
    }
  };

  const handleOpenDialog = (charge?: EmployeCharge) => {
    if (charge) {
      setEditingCharge(charge);
      setFormData({
        MATRICULE: charge.MATRICULE,
        CODE_INTER: charge.CODE_INTER,
        DATE_DEBUT: charge.DATE_DEBUT,
        DATE_FIN: charge.DATE_FIN,
        HEURES_TRAVAILLEES: charge.HEURES_TRAVAILLEES.toString(),
        COUT_HORAIRE: charge.COUT_HORAIRE.toString(),
        OBSERVATIONS: charge.OBSERVATIONS,
        STATU: charge.STATU
      });
    } else {
      setEditingCharge(null);
      setFormData({
        MATRICULE: '',
        CODE_INTER: '',
        DATE_DEBUT: '',
        DATE_FIN: '',
        HEURES_TRAVAILLEES: '',
        COUT_HORAIRE: '',
        OBSERVATIONS: '',
        STATU: true
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingCharge(null);
    setFormData({
      MATRICULE: '',
      CODE_INTER: '',
      DATE_DEBUT: '',
      DATE_FIN: '',
      HEURES_TRAVAILLEES: '',
      COUT_HORAIRE: '',
      OBSERVATIONS: '',
      STATU: true
    });
  };

  const handleSubmit = async () => {
    try {
      if (editingCharge) {
        await employeChargeService.updateEmployeCharge(editingCharge.ID.toString(), {
          ...formData,
          HEURES_TRAVAILLEES: parseFloat(formData.HEURES_TRAVAILLEES),
          COUT_HORAIRE: parseFloat(formData.COUT_HORAIRE)
        });
      } else {
        await employeChargeService.createEmployeCharge({
          ...formData,
          HEURES_TRAVAILLEES: parseFloat(formData.HEURES_TRAVAILLEES),
          COUT_HORAIRE: parseFloat(formData.COUT_HORAIRE)
        });
      }
      handleCloseDialog();
      fetchEmployeCharges();
    } catch (err: any) {
      setError(err.message || 'Erreur lors de la sauvegarde');
    }
  };

  const handleDelete = async (id: number) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cette charge employé ?')) {
      try {
        await employeChargeService.deleteEmployeCharge(id.toString());
        fetchEmployeCharges();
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

      const response = await employeChargeService.uploadEmployeCharges(uploadFile);
      
      if (response.success) {
        setUploadSuccess(`Import réussi: ${response.data.imported} charges importées, ${response.data.updated} mises à jour`);
        setUploadFile(null);
        // Refresh the employe charges list
        fetchEmployeCharges();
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

  const getStatusColor = (status: boolean) => {
    return status ? 'success' : 'error';
  };

  const getStatusText = (status: boolean) => {
    return status ? 'Actif' : 'Inactif';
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
          <EmployeeChargeIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
          <Typography variant="h4" component="h1">
            Gestion des Charges Employés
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
            Nouvelle Charge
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
                <TableCell>ID</TableCell>
                <TableCell>Matricule</TableCell>
                <TableCell>Code Intervention</TableCell>
                <TableCell>Date Début</TableCell>
                <TableCell>Date Fin</TableCell>
                <TableCell>Heures Travaillées</TableCell>
                <TableCell>Coût Horaire (€)</TableCell>
                <TableCell>Statut</TableCell>
                <TableCell>Actions</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {employeCharges.map((charge) => (
                <TableRow key={charge.ID}>
                  <TableCell>{charge.ID}</TableCell>
                  <TableCell>{charge.MATRICULE}</TableCell>
                  <TableCell>{charge.CODE_INTER}</TableCell>
                  <TableCell>{charge.DATE_DEBUT ? new Date(charge.DATE_DEBUT).toLocaleDateString() : '-'}</TableCell>
                  <TableCell>{charge.DATE_FIN ? new Date(charge.DATE_FIN).toLocaleDateString() : '-'}</TableCell>
                  <TableCell>{charge.HEURES_TRAVAILLEES}</TableCell>
                  <TableCell>{charge.COUT_HORAIRE}</TableCell>
                  <TableCell>
                    <Chip
                      label={getStatusText(charge.STATU)}
                      color={getStatusColor(charge.STATU) as any}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(charge)}
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      color="error"
                      onClick={() => handleDelete(charge.ID)}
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
          {editingCharge ? 'Modifier la Charge' : 'Nouvelle Charge'}
        </DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Matricule Employé"
                value={formData.MATRICULE}
                onChange={(e) => setFormData({ ...formData, MATRICULE: e.target.value })}
              />
              <TextField
                fullWidth
                label="Code Intervention"
                value={formData.CODE_INTER}
                onChange={(e) => setFormData({ ...formData, CODE_INTER: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Date de Début"
                type="date"
                value={formData.DATE_DEBUT}
                onChange={(e) => setFormData({ ...formData, DATE_DEBUT: e.target.value })}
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
                label="Heures Travaillées"
                type="number"
                value={formData.HEURES_TRAVAILLEES}
                onChange={(e) => setFormData({ ...formData, HEURES_TRAVAILLEES: e.target.value })}
              />
              <TextField
                fullWidth
                label="Coût Horaire (€)"
                type="number"
                value={formData.COUT_HORAIRE}
                onChange={(e) => setFormData({ ...formData, COUT_HORAIRE: e.target.value })}
              />
            </Box>
            <TextField
              fullWidth
              label="Observations"
              value={formData.OBSERVATIONS}
              onChange={(e) => setFormData({ ...formData, OBSERVATIONS: e.target.value })}
              multiline
              rows={3}
              sx={{ mb: 2 }}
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
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingCharge ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>

      {/* Upload Dialog */}
      <Dialog open={uploadDialogOpen} onClose={handleCloseUploadDialog} maxWidth="sm" fullWidth>
        <DialogTitle>Importer des Charges Employés depuis un fichier CSV</DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Typography variant="body2" color="text.secondary" sx={{ mb: 2 }}>
              Format attendu: MATRICULE, CODE_INTER, DATE_DEBUT, DATE_FIN, HEURES_TRAVAILLEES, COUT_HORAIRE, OBSERVATIONS, STATU
            </Typography>
            
            <Box sx={{ mb: 2 }}>
              <Button
                variant="outlined"
                size="small"
                onClick={() => {
                  const link = document.createElement('a');
                  link.href = '/sample_employe_charges.csv';
                  link.download = 'sample_employe_charges.csv';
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
              <strong>Statut:</strong> true/1 (Actif), false/0 (Inactif)<br/>
              <strong>Dates:</strong> Format DD/MM/YYYY, YYYY-MM-DD, ou DD-MM-YYYY<br/>
              <strong>Heures:</strong> en heures (ex: 8.5 pour 8h30)<br/>
              <strong>Coût:</strong> en euros par heure<br/>
              <strong>Champs requis:</strong> Matricule, Code Intervention, Date de début<br/>
              <strong>Note:</strong> Les employés et interventions référencés doivent exister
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

export default EmployeCharges;

