import React, { useState, useEffect } from 'react';
import {
  Box,
  Button,
  Dialog,
  DialogTitle,
  DialogContent,
  DialogActions,
  TextField,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Paper,
  IconButton,
  Chip,
  Alert,
  CircularProgress,
  Typography,
  FormControl,
  InputLabel,
  Select,
  MenuItem,
  Snackbar
} from '@mui/material';
import { Add as AddIcon, Edit as EditIcon, Delete as DeleteIcon, Upload as UploadIcon } from '@mui/icons-material';
import { zoneService } from '../../services/api';

// API Configuration
const API_BASE_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000';

interface Zone {
  CODE_ZONE: string;
  DESC_ZONE: string;
  RESPONSABLE?: string;
  LOCALISATION?: string;
  CRITICITE: number;
  OBSERVATIONS?: string;
  created_at?: string;
  updated_at?: string;
}

const Zones: React.FC = () => {
  const [zones, setZones] = useState<Zone[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [openDialog, setOpenDialog] = useState(false);
  const [editingZone, setEditingZone] = useState<Zone | null>(null);
  const [formData, setFormData] = useState({
    CODE_ZONE: '',
    DESC_ZONE: '',
    RESPONSABLE: '',
    LOCALISATION: '',
    CRITICITE: 1,
    OBSERVATIONS: ''
  });
  const [uploadDialogOpen, setUploadDialogOpen] = useState(false);
  const [uploading, setUploading] = useState(false);
  const [uploadMessage, setUploadMessage] = useState('');
  const [uploadSeverity, setUploadSeverity] = useState<'success' | 'error' | 'info'>('info');

  // Auto-clear error after 8 seconds
  useEffect(() => {
    if (error) {
      const timer = setTimeout(() => {
        setError(null);
      }, 8000);
      return () => clearTimeout(timer);
    }
  }, [error]);

  useEffect(() => {
    fetchZones();
  }, []);

  const fetchZones = async () => {
    try {
      setLoading(true);
      setError(null);
      console.log('Fetching zones...');
      const response = await zoneService.getZones();
      
      // Debug logging
      console.log('Zones API response:', response);
      
      // Handle paginated response - extract zones from response.data.data
      if (response && response.success && response.data) {
        if (typeof response.data === 'object' && 'data' in response.data && Array.isArray(response.data.data)) {
          // Paginated response
          console.log('Using paginated data:', response.data.data);
          setZones(response.data.data);
        } else if (Array.isArray(response.data)) {
          // Non-paginated response
          console.log('Using non-paginated data:', response.data);
          setZones(response.data);
        } else {
          console.warn('Unexpected zones response format:', response);
          setZones([]);
        }
      } else {
        console.warn('Unexpected zones response format:', response);
        setZones([]);
      }
    } catch (err: any) {
      console.error('Error fetching zones:', err);
      console.log('Error details:', {
        message: err.message,
        response: err.response?.data,
        status: err.response?.status
      });
      setError(`Erreur lors du chargement des zones: ${err.message}`);
      setZones([]);
    } finally {
      setLoading(false);
    }
  };

  const handleOpenDialog = (zone?: Zone) => {
    if (zone) {
      setEditingZone(zone);
      setFormData({
        CODE_ZONE: zone.CODE_ZONE,
        DESC_ZONE: zone.DESC_ZONE,
        RESPONSABLE: zone.RESPONSABLE || '',
        LOCALISATION: zone.LOCALISATION || '',
        CRITICITE: zone.CRITICITE,
        OBSERVATIONS: zone.OBSERVATIONS || ''
      });
    } else {
      setEditingZone(null);
      setFormData({
        CODE_ZONE: '',
        DESC_ZONE: '',
        RESPONSABLE: '',
        LOCALISATION: '',
        CRITICITE: 1,
        OBSERVATIONS: ''
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingZone(null);
    setFormData({
      CODE_ZONE: '',
      DESC_ZONE: '',
      RESPONSABLE: '',
      LOCALISATION: '',
      CRITICITE: 1,
      OBSERVATIONS: ''
    });
  };

  const handleSubmit = async () => {
    try {
      console.log('Submitting zone data:', formData);
      if (editingZone) {
        console.log('Updating zone:', editingZone.CODE_ZONE);
        const result = await zoneService.updateZone(editingZone.CODE_ZONE, formData);
        console.log('Update result:', result);
      } else {
        console.log('Creating new zone');
        const result = await zoneService.createZone(formData);
        console.log('Create result:', result);
      }
      handleCloseDialog();
      fetchZones();
      setError(null); // Clear any previous errors
    } catch (err: any) {
      console.error('Error saving zone:', err);
      console.log('Error details:', {
        message: err.message,
        response: err.response?.data,
        status: err.response?.status
      });
      if (err.message === 'Erreur de validation') {
        setError('Erreur de validation des données');
      } else if (err.message) {
        setError(`Erreur lors de la sauvegarde: ${err.message}`);
      } else {
        setError('Erreur lors de la sauvegarde');
      }
    }
  };

  const handleDelete = async (codeZone: string) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cette zone ?\n\n⚠️ ATTENTION: Cette action supprimera également tous les ateliers, équipements et ordres de maintenance associés à cette zone.\n\nCette action est irréversible.')) {
      try {
        await zoneService.deleteZone(codeZone);
        fetchZones();
        // Clear any previous errors on success
        setError(null);
      } catch (err: any) {
        console.error('Error deleting zone:', err);
        console.log('Error details:', {
          message: err.message,
          response: err.response?.data,
          status: err.response?.status
        });
        
        // Handle any error messages from the backend
        if (err.message) {
          setError(`Erreur lors de la suppression: ${err.message}`);
        } else {
          setError('Erreur lors de la suppression');
        }
      }
    }
  };

  const handleFileUpload = async (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0];
    if (!file) return;

    // Validate file type
    const allowedTypes = ['.csv', '.xlsx', '.xls'];
    const fileExtension = file.name.toLowerCase().substring(file.name.lastIndexOf('.'));
    
    if (!allowedTypes.includes(fileExtension)) {
      setUploadMessage('❌ Format de fichier non supporté. Utilisez .xlsx, .xls ou .csv');
      setUploadSeverity('error');
      return;
    }

    // Validate file size (10MB limit)
    const maxSize = 10 * 1024 * 1024; // 10MB in bytes
    if (file.size > maxSize) {
      setUploadMessage('❌ Fichier trop volumineux. Taille maximum: 10MB');
      setUploadSeverity('error');
      return;
    }

    setUploading(true);
    setUploadMessage('Upload en cours...');
    setUploadSeverity('info');

    const formData = new FormData();
    formData.append('excel_file', file);

          try {
        const response = await fetch(`${API_BASE_URL}/api/maintenance/zones/upload-excel`, {
        method: 'POST',
        body: formData,
        headers: {
          'Authorization': `Bearer ${localStorage.getItem('jwt_token')}`,
        }
      });

      const result = await response.json();

      if (response.ok) {
        setUploadMessage(`✅ Upload réussi! ${result.data.imported} zones importées, ${result.data.updated} mises à jour`);
        setUploadSeverity('success');
        fetchZones(); // Refresh the zones list
      } else {
        // Handle specific Excel file error
        if (result.file_type === 'excel') {
          setUploadMessage(`📊 ${result.message}`);
          setUploadSeverity('info');
        } else {
          setUploadMessage(`❌ Erreur: ${result.message}`);
          setUploadSeverity('error');
        }
      }
          } catch (err: any) {
        console.error('Upload error:', err);
        if (err.name === 'SyntaxError') {
          setUploadMessage('❌ Erreur de réponse du serveur - vérifiez que le serveur Laravel est en cours d\'exécution');
        } else {
          setUploadMessage('❌ Erreur de connexion lors de l\'upload');
        }
        setUploadSeverity('error');
      } finally {
      setUploading(false);
      setUploadDialogOpen(false);
    }
  };

  const handleUploadClick = () => {
    setUploadDialogOpen(true);
  };

  const getCriticiteText = (criticite: number): string => {
    switch (criticite) {
      case 1: return 'Faible';
      case 2: return 'Moyenne';
      case 3: return 'Élevée';
      case 4: return 'Critique';
      default: return 'Non définie';
    }
  };

  const getCriticiteColor = (criticite: number): "default" | "primary" | "secondary" | "error" | "info" | "success" | "warning" => {
    switch (criticite) {
      case 1: return 'success';
      case 2: return 'info';
      case 3: return 'warning';
      case 4: return 'error';
      default: return 'default';
    }
  };

  if (loading) {
    return (
      <Box display="flex" justifyContent="center" alignItems="center" minHeight="400px">
        <CircularProgress />
      </Box>
    );
  }

  return (
    <Box p={3}>
      <Box display="flex" justifyContent="space-between" alignItems="center" mb={3}>
        <Typography variant="h4">Gestion des Zones</Typography>
        <Box display="flex" gap={2}>
          <Button
            variant="outlined"
            startIcon={<UploadIcon />}
            onClick={handleUploadClick}
            disabled={uploading}
          >
            {uploading ? 'Upload en cours...' : 'Upload Excel'}
          </Button>
          <Button
            variant="contained"
            startIcon={<AddIcon />}
            onClick={() => handleOpenDialog()}
          >
            Nouvelle Zone
          </Button>
        </Box>
      </Box>

      {/* Info about zone deletion */}
      <Alert severity="info" sx={{ mb: 2 }}>
        <Typography variant="body2">
          <strong>Note:</strong> La suppression d'une zone supprimera automatiquement tous les ateliers, équipements et ordres de maintenance associés.
        </Typography>
      </Alert>

      {error && (
        <Alert 
          severity="error" 
          sx={{ mb: 2 }}
          onClose={() => setError(null)}
          action={
            <Button color="inherit" size="small" onClick={() => setError(null)}>
              Fermer
            </Button>
          }
        >
          <Typography variant="body2">
            {error}
          </Typography>
        </Alert>
      )}

      <TableContainer component={Paper}>
        <Table>
          <TableHead>
            <TableRow>
              <TableCell>Code Zone</TableCell>
              <TableCell>Description</TableCell>
              <TableCell>Responsable</TableCell>
              <TableCell>Localisation</TableCell>
              <TableCell>Criticité</TableCell>
              <TableCell>Actions</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {Array.isArray(zones) && zones.length > 0 ? (
              zones.map((zone) => (
                <TableRow key={zone.CODE_ZONE}>
                  <TableCell>{zone.CODE_ZONE}</TableCell>
                  <TableCell>{zone.DESC_ZONE}</TableCell>
                  <TableCell>{zone.RESPONSABLE || '-'}</TableCell>
                  <TableCell>{zone.LOCALISATION || '-'}</TableCell>
                  <TableCell>
                    <Chip
                      label={getCriticiteText(zone.CRITICITE)}
                      color={getCriticiteColor(zone.CRITICITE)}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(zone)}
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      onClick={() => handleDelete(zone.CODE_ZONE)}
                      color="error"
                    >
                      <DeleteIcon />
                    </IconButton>
                  </TableCell>
                </TableRow>
              ))
            ) : (
              <TableRow>
                <TableCell colSpan={6} align="center">
                  Aucune zone trouvée
                </TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>

      <Dialog open={openDialog} onClose={handleCloseDialog} maxWidth="sm" fullWidth>
        <DialogTitle>
          {editingZone ? 'Modifier la Zone' : 'Nouvelle Zone'}
        </DialogTitle>
        <DialogContent>
          <TextField
            fullWidth
            label="Code Zone"
            value={formData.CODE_ZONE}
            onChange={(e) => setFormData({ ...formData, CODE_ZONE: e.target.value })}
            margin="normal"
            required
            disabled={!!editingZone}
          />
          <TextField
            fullWidth
            label="Description"
            value={formData.DESC_ZONE}
            onChange={(e) => setFormData({ ...formData, DESC_ZONE: e.target.value })}
            margin="normal"
            required
          />
          <FormControl fullWidth margin="normal">
            <InputLabel id="criticite-label">Criticité</InputLabel>
            <Select
              labelId="criticite-label"
              value={formData.CRITICITE}
              label="Criticité"
              onChange={(e) => setFormData({ ...formData, CRITICITE: parseInt(e.target.value as string, 10) })}
            >
              <MenuItem value={1}>Faible</MenuItem>
              <MenuItem value={2}>Moyenne</MenuItem>
              <MenuItem value={3}>Élevée</MenuItem>
              <MenuItem value={4}>Critique</MenuItem>
            </Select>
          </FormControl>
          <TextField
            fullWidth
            label="Observations"
            value={formData.OBSERVATIONS}
            onChange={(e) => setFormData({ ...formData, OBSERVATIONS: e.target.value })}
            margin="normal"
            multiline
            rows={2}
          />
          <TextField
            fullWidth
            label="Responsable"
            value={formData.RESPONSABLE}
            onChange={(e) => setFormData({ ...formData, RESPONSABLE: e.target.value })}
            margin="normal"
          />
          <TextField
            fullWidth
            label="Localisation"
            value={formData.LOCALISATION}
            onChange={(e) => setFormData({ ...formData, LOCALISATION: e.target.value })}
            margin="normal"
          />
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingZone ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>

              {/* Upload Excel Dialog */}
      <Dialog open={uploadDialogOpen} onClose={() => setUploadDialogOpen(false)} maxWidth="sm" fullWidth>
        <DialogTitle>
          📊 Upload Zones Excel
        </DialogTitle>
        <DialogContent>
          <Box p={2}>
            <Typography variant="body2" color="text.secondary" mb={3}>
              Sélectionnez votre fichier Excel (.xlsx, .xls) ou CSV (.csv) pour importer des zones. Le fichier doit contenir les colonnes suivantes:
            </Typography>
            
            <Alert severity="info" sx={{ mb: 3 }}>
              <Typography variant="body2">
                <strong>💡 Astuce:</strong> Si vous avez un fichier Excel, vous pouvez le sauvegarder au format CSV depuis Excel (Fichier → Enregistrer sous → Type: CSV UTF-8).
              </Typography>
            </Alert>
            
                         <Box mb={3}>
               <Typography variant="subtitle2" fontWeight="bold" mb={1}>
                 Ordre des colonnes CSV:
               </Typography>
               <Typography variant="body2" component="div" sx={{ fontFamily: 'monospace', fontSize: '0.875rem' }}>
                 1. Code zone (obligatoire)<br/>
                 2. Description de la zone (obligatoire)<br/>
                 3. Responsable<br/>
                 4. Localisation<br/>
                 5. Criticité (1-4)<br/>
                 6. Observations (peut inclure Entité et Groupe Zone)
               </Typography>
               <Typography variant="caption" color="text.secondary" sx={{ mt: 1, display: 'block' }}>
                 💡 <strong>Important:</strong> L'ordre des colonnes doit être exactement comme indiqué ci-dessus.
               </Typography>
             </Box>

            <Box textAlign="center">
              <input
                accept=".csv,.xlsx,.xls"
                style={{ display: 'none' }}
                id="excel-file-input"
                type="file"
                onChange={handleFileUpload}
                disabled={uploading}
              />
              <label htmlFor="excel-file-input">
                <Button
                  variant="contained"
                  component="span"
                  startIcon={<UploadIcon />}
                  disabled={uploading}
                  sx={{ minWidth: 200 }}
                >
                  {uploading ? 'Upload en cours...' : 'Sélectionner fichier Excel/CSV'}
                </Button>
              </label>
            </Box>

            <Typography variant="caption" color="text.secondary" sx={{ display: 'block', mt: 2, textAlign: 'center' }}>
              Formats acceptés: .xlsx, .xls, .csv (max 10MB)
            </Typography>
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={() => setUploadDialogOpen(false)} disabled={uploading}>
            Annuler
          </Button>
        </DialogActions>
      </Dialog>

      {/* Upload Result Snackbar */}
      <Snackbar
        open={!!uploadMessage}
        autoHideDuration={6000}
        onClose={() => setUploadMessage('')}
        anchorOrigin={{ vertical: 'top', horizontal: 'center' }}
      >
        <Alert 
          onClose={() => setUploadMessage('')} 
          severity={uploadSeverity}
          sx={{ width: '100%' }}
        >
          {uploadMessage}
        </Alert>
      </Snackbar>
    </Box>
  );
};

export default Zones;
