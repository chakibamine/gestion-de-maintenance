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
  FormControl,
  InputLabel,
  Select,
  MenuItem
} from '@mui/material';
import {
  Business as AtelierIcon,
  Add as AddIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Visibility as ViewIcon,
  Upload as UploadIcon
} from '@mui/icons-material';
import { atelierService, zoneService } from '../../services/api';

interface Atelier {
  CODE_AT: string;
  DESC_AT: string;
  CODE_ZONE: string;
  RESPONSABLE: string;
  CAPACITE: number;
  OBSERVATIONS?: string;
  created_at?: string;
  updated_at?: string;
}

const Ateliers: React.FC = () => {
  const [ateliers, setAteliers] = useState<Atelier[]>([]);
  const [zones, setZones] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [openDialog, setOpenDialog] = useState(false);
  const [editingAtelier, setEditingAtelier] = useState<Atelier | null>(null);
  const [formData, setFormData] = useState({
    CODE_AT: '',
    DESC_AT: '',
    CODE_ZONE: '',
    RESPONSABLE: '',
    CAPACITE: '',
    OBSERVATIONS: ''
  });
  const [uploadDialogOpen, setUploadDialogOpen] = useState(false);
  const [uploading, setUploading] = useState(false);
  const [uploadMessage, setUploadMessage] = useState('');
  const [uploadSeverity, setUploadSeverity] = useState<'success' | 'error' | 'info'>('info');

  useEffect(() => {
    fetchAteliers();
    fetchZones();
  }, []);

  const fetchAteliers = async () => {
    try {
      setLoading(true);
      const response = await atelierService.getAteliers();
      
      // Handle paginated response - extract ateliers from response.data.data
      if (response && response.success && response.data) {
        if (typeof response.data === 'object' && 'data' in response.data && Array.isArray(response.data.data)) {
          // Paginated response
          setAteliers(response.data.data);
        } else if (Array.isArray(response.data)) {
          // Non-paginated response
          setAteliers(response.data);
        } else {
          console.warn('Unexpected ateliers response format:', response);
          setAteliers([]);
        }
      } else {
        console.warn('Unexpected ateliers response format:', response);
        setAteliers([]);
      }
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des ateliers');
    } finally {
      setLoading(false);
    }
  };

  const fetchZones = async () => {
    try {
      const response = await zoneService.getZones();
      
      if (response && response.success && response.data) {
        if (typeof response.data === 'object' && 'data' in response.data && Array.isArray(response.data.data)) {
          // Paginated response
          setZones(response.data.data);
        } else if (Array.isArray(response.data)) {
          // Non-paginated response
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
      setZones([]);
    }
  };

  const handleOpenDialog = (atelier?: Atelier) => {
    if (atelier) {
      setEditingAtelier(atelier);
      setFormData({
        CODE_AT: atelier.CODE_AT,
        DESC_AT: atelier.DESC_AT,
        CODE_ZONE: atelier.CODE_ZONE,
        RESPONSABLE: atelier.RESPONSABLE,
        CAPACITE: atelier.CAPACITE.toString(),
        OBSERVATIONS: atelier.OBSERVATIONS || ''
      });
    } else {
      setEditingAtelier(null);
      setFormData({
        CODE_AT: '',
        DESC_AT: '',
        CODE_ZONE: '',
        RESPONSABLE: '',
        CAPACITE: '',
        OBSERVATIONS: ''
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingAtelier(null);
    setFormData({
      CODE_AT: '',
      DESC_AT: '',
      CODE_ZONE: '',
      RESPONSABLE: '',
      CAPACITE: '',
      OBSERVATIONS: ''
    });
  };

  const handleSubmit = async () => {
    try {
      if (editingAtelier) {
        await atelierService.updateAtelier(editingAtelier.CODE_AT, {
          ...formData,
          CAPACITE: parseInt(formData.CAPACITE)
        });
      } else {
        await atelierService.createAtelier({
          ...formData,
          CAPACITE: parseInt(formData.CAPACITE)
        });
      }
      handleCloseDialog();
      fetchAteliers();
    } catch (err: any) {
      setError(err.message || 'Erreur lors de la sauvegarde');
    }
  };

  const handleDelete = async (id: string) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cet atelier ?\n\n⚠️ ATTENTION: Cette action supprimera également tous les équipements et ordres de maintenance associés à cet atelier.\n\nCette action est irréversible.')) {
      try {
        await atelierService.deleteAtelier(id);
        fetchAteliers();
      } catch (err: any) {
        setError(err.message || 'Erreur lors de la suppression');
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
      const result = await atelierService.uploadAteliers(file);

      if (result.success) {
        setUploadMessage(`✅ Upload réussi! ${result.data.imported} ateliers importés, ${result.data.updated} mis à jour`);
        setUploadSeverity('success');
        fetchAteliers(); // Refresh the ateliers list
      } else {
        setUploadMessage(`❌ Erreur: ${result.message}`);
        setUploadSeverity('error');
      }
    } catch (err: any) {
      console.error('Upload error:', err);
      setUploadMessage(`❌ Erreur: ${err.message}`);
      setUploadSeverity('error');
    } finally {
      setUploading(false);
      setUploadDialogOpen(false);
    }
  };

  const handleUploadClick = () => {
    setUploadDialogOpen(true);
  };

  const getStatusColor = (status: string) => {
    switch (status.toLowerCase()) {
      case 'actif':
        return 'success';
      case 'inactif':
        return 'error';
      case 'maintenance':
        return 'warning';
      default:
        return 'default';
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
    <Box>
      <Box display="flex" alignItems="center" justifyContent="space-between" mb={3}>
        <Box display="flex" alignItems="center">
          <AtelierIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
          <Typography variant="h4" component="h1">
            Gestion des Ateliers
          </Typography>
        </Box>
        <Box>
          <Button
            variant="outlined"
            startIcon={<UploadIcon />}
            onClick={handleUploadClick}
            sx={{ mr: 2 }}
          >
            Upload CSV
          </Button>
          <Button
            variant="contained"
            startIcon={<AddIcon />}
            onClick={() => handleOpenDialog()}
          >
            Nouvel Atelier
          </Button>
        </Box>
      </Box>

      {/* Info about atelier deletion */}
      <Alert severity="info" sx={{ mb: 2 }}>
        <Typography variant="body2">
          <strong>Note:</strong> La suppression d'un atelier supprimera automatiquement tous les équipements et ordres de maintenance associés.
        </Typography>
      </Alert>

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
                <TableCell>Code Atelier</TableCell>
                <TableCell>Description</TableCell>
                <TableCell>Zone</TableCell>
                <TableCell>Responsable</TableCell>
                <TableCell>Capacité</TableCell>
                <TableCell>Observations</TableCell>
                <TableCell>Actions</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {ateliers.map((atelier) => (
                <TableRow key={atelier.CODE_AT}>
                  <TableCell>{atelier.CODE_AT}</TableCell>
                  <TableCell>{atelier.DESC_AT}</TableCell>
                  <TableCell>
                    {(() => {
                      const zone = zones.find(z => z.CODE_ZONE === atelier.CODE_ZONE);
                      return zone ? `${atelier.CODE_ZONE} - ${zone.DESC_ZONE}` : atelier.CODE_ZONE;
                    })()}
                  </TableCell>
                  <TableCell>{atelier.RESPONSABLE}</TableCell>
                  <TableCell>{atelier.CAPACITE}</TableCell>
                  <TableCell>{atelier.OBSERVATIONS || '-'}</TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(atelier)}
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      color="error"
                      onClick={() => handleDelete(atelier.CODE_AT)}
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

      <Dialog open={openDialog} onClose={handleCloseDialog} maxWidth="sm" fullWidth>
        <DialogTitle>
          {editingAtelier ? 'Modifier l\'Atelier' : 'Nouvel Atelier'}
        </DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <TextField
              fullWidth
              label="Code Atelier"
              value={formData.CODE_AT}
              onChange={(e) => setFormData({ ...formData, CODE_AT: e.target.value })}
              sx={{ mb: 2 }}
            />
            <TextField
              fullWidth
              label="Description"
              value={formData.DESC_AT}
              onChange={(e) => setFormData({ ...formData, DESC_AT: e.target.value })}
              multiline
              rows={3}
              sx={{ mb: 2 }}
            />
            <TextField
              fullWidth
              label="Responsable"
              value={formData.RESPONSABLE}
              onChange={(e) => setFormData({ ...formData, RESPONSABLE: e.target.value })}
              sx={{ mb: 2 }}
            />
            <TextField
              fullWidth
              label="Capacité"
              type="number"
              value={formData.CAPACITE}
              onChange={(e) => setFormData({ ...formData, CAPACITE: e.target.value })}
              sx={{ mb: 2 }}
            />
            <TextField
              fullWidth
              label="Observations"
              value={formData.OBSERVATIONS}
              onChange={(e) => setFormData({ ...formData, OBSERVATIONS: e.target.value })}
              multiline
              rows={2}
              sx={{ mb: 2 }}
            />
            <FormControl fullWidth sx={{ mb: 2 }}>
              <InputLabel id="zone-label">Zone</InputLabel>
              <Select
                labelId="zone-label"
                value={formData.CODE_ZONE}
                label="Zone"
                onChange={(e) => setFormData({ ...formData, CODE_ZONE: e.target.value })}
                required
              >
                {zones.map((zone) => (
                  <MenuItem key={zone.CODE_ZONE} value={zone.CODE_ZONE}>
                    {zone.CODE_ZONE} - {zone.DESC_ZONE}
                  </MenuItem>
                ))}
              </Select>
            </FormControl>
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingAtelier ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>

      {/* Upload Dialog */}
      <Dialog open={uploadDialogOpen} onClose={() => setUploadDialogOpen(false)} maxWidth="sm" fullWidth>
        <DialogTitle>📊 Upload Ateliers Excel/CSV</DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Alert severity="info" sx={{ mb: 3 }}>
              <Typography variant="body2">
                <strong>💡 Astuce:</strong> Si vous avez un fichier Excel, vous pouvez le sauvegarder au format CSV depuis Excel (Fichier → Enregistrer sous → Type: CSV UTF-8).
              </Typography>
            </Alert>
            
            <Alert severity="warning" sx={{ mb: 3 }}>
              <Typography variant="body2">
                <strong>⚠️ Important:</strong> Assurez-vous que les zones référencées dans votre fichier existent déjà dans le système.
              </Typography>
            </Alert>

            <Typography variant="body2" sx={{ mb: 2 }}>
              <strong>Format CSV requis:</strong><br/>
              1. Code atelier<br/>
              2. Description de l'atelier<br/>
              3. Code zone<br/>
              4. Responsable<br/>
              5. Capacité<br/>
              6. Observations
            </Typography>

            <input
              accept=".csv,.xlsx,.xls"
              id="excel-file-input"
              type="file"
              onChange={handleFileUpload}
              disabled={uploading}
              style={{ display: 'none' }}
            />
            <label htmlFor="excel-file-input">
              <Button
                variant="contained"
                component="span"
                disabled={uploading}
                fullWidth
                sx={{ mb: 2 }}
              >
                {uploading ? 'Upload en cours...' : 'Sélectionner un fichier'}
              </Button>
            </label>

            {uploadMessage && (
              <Alert severity={uploadSeverity} sx={{ mt: 2 }}>
                {uploadMessage}
              </Alert>
            )}
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={() => setUploadDialogOpen(false)} disabled={uploading}>
            Fermer
          </Button>
        </DialogActions>
      </Dialog>
    </Box>
  );
};

export default Ateliers;
