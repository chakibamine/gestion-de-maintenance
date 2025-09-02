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
  Engineering as InterventionIcon,
  Add as AddIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Upload as UploadIcon
} from '@mui/icons-material';
import { interventionService } from '../../services/api';

interface Intervention {
  CODE_INTER: string;
  DESC_INTER: string;
  TYPE_INTER: string;
  NIVEAU_DIFFICULTE: number;
  DUREE_PREVUE: number;
  COUT_PREVU: number;
  PROCEDURE: string;
  PIECES_NECESSAIRES: string;
  OBSERVATIONS: string;
}

interface FormData {
  CODE_INTER: string;
  DESC_INTER: string;
  TYPE_INTER: string;
  NIVEAU_DIFFICULTE: string;
  DUREE_PREVUE: string;
  COUT_PREVU: string;
  PROCEDURE: string;
  PIECES_NECESSAIRES: string;
  OBSERVATIONS: string;
}

const Interventions: React.FC = () => {
  const [interventions, setInterventions] = useState<Intervention[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [openDialog, setOpenDialog] = useState(false);
  const [editingIntervention, setEditingIntervention] = useState<Intervention | null>(null);
  const [formData, setFormData] = useState<FormData>({
    CODE_INTER: '',
    DESC_INTER: '',
    TYPE_INTER: '',
    NIVEAU_DIFFICULTE: '2',
    DUREE_PREVUE: '',
    COUT_PREVU: '',
    PROCEDURE: '',
    PIECES_NECESSAIRES: '',
    OBSERVATIONS: ''
  });

  // Upload state
  const [uploadDialogOpen, setUploadDialogOpen] = useState(false);
  const [uploadFile, setUploadFile] = useState<File | null>(null);
  const [uploading, setUploading] = useState(false);
  const [uploadError, setUploadError] = useState('');
  const [uploadSuccess, setUploadSuccess] = useState('');

  useEffect(() => {
    fetchInterventions();
  }, []);

  const fetchInterventions = async () => {
    try {
      setLoading(true);
      const response = await interventionService.getInterventions();
      // Handle paginated response: response.data.data contains the actual array
      if (response.data && (response.data as any).data && Array.isArray((response.data as any).data)) {
        setInterventions((response.data as any).data);
      } else if (Array.isArray(response.data)) {
        // Fallback for non-paginated response
        setInterventions(response.data);
      } else {
        console.warn('Unexpected interventions response format:', response);
        setInterventions([]);
      }
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des interventions');
      setInterventions([]);
    } finally {
      setLoading(false);
    }
  };

  const handleOpenDialog = (intervention?: Intervention) => {
    if (intervention) {
      setEditingIntervention(intervention);
      setFormData({
        CODE_INTER: intervention.CODE_INTER,
        DESC_INTER: intervention.DESC_INTER,
        TYPE_INTER: intervention.TYPE_INTER,
        NIVEAU_DIFFICULTE: intervention.NIVEAU_DIFFICULTE.toString(),
        DUREE_PREVUE: intervention.DUREE_PREVUE.toString(),
        COUT_PREVU: intervention.COUT_PREVU.toString(),
        PROCEDURE: intervention.PROCEDURE,
        PIECES_NECESSAIRES: intervention.PIECES_NECESSAIRES,
        OBSERVATIONS: intervention.OBSERVATIONS
      });
    } else {
      setEditingIntervention(null);
      setFormData({
        CODE_INTER: '',
        DESC_INTER: '',
        TYPE_INTER: '',
        NIVEAU_DIFFICULTE: '2',
        DUREE_PREVUE: '',
        COUT_PREVU: '',
        PROCEDURE: '',
        PIECES_NECESSAIRES: '',
        OBSERVATIONS: ''
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingIntervention(null);
          setFormData({
        CODE_INTER: '',
        DESC_INTER: '',
        TYPE_INTER: '',
        NIVEAU_DIFFICULTE: '2',
        DUREE_PREVUE: '',
        COUT_PREVU: '',
        PROCEDURE: '',
        PIECES_NECESSAIRES: '',
        OBSERVATIONS: ''
      });
  };

  const handleSubmit = async () => {
    try {
      if (editingIntervention) {
        await interventionService.updateIntervention(editingIntervention.CODE_INTER, {
          ...formData,
          NIVEAU_DIFFICULTE: parseInt(formData.NIVEAU_DIFFICULTE),
          DUREE_PREVUE: parseInt(formData.DUREE_PREVUE),
          COUT_PREVU: parseFloat(formData.COUT_PREVU)
        });
      } else {
        await interventionService.createIntervention({
          ...formData,
          NIVEAU_DIFFICULTE: parseInt(formData.NIVEAU_DIFFICULTE),
          DUREE_PREVUE: parseInt(formData.DUREE_PREVUE),
          COUT_PREVU: parseFloat(formData.COUT_PREVU)
        });
      }
      handleCloseDialog();
      fetchInterventions();
    } catch (err: any) {
      setError(err.message || 'Erreur lors de la sauvegarde');
    }
  };

  const handleDelete = async (codeInter: string) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cette intervention ?')) {
      try {
        await interventionService.deleteIntervention(codeInter);
        fetchInterventions();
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

      const response = await interventionService.uploadInterventions(uploadFile);
      
      if (response.success) {
        setUploadSuccess(`Import réussi: ${response.data.imported} interventions importées, ${response.data.updated} mises à jour`);
        setUploadFile(null);
        // Refresh the interventions list
        fetchInterventions();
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

  const getTypeText = (type: string) => {
    switch (type) {
      case 'P':
        return 'Préventive';
      case 'C':
        return 'Corrective';
      case 'U':
        return 'Urgente';
      case 'M':
        return 'Modification';
      default:
        return 'Non définie';
    }
  };

  const getTypeColor = (type: string) => {
    switch (type) {
      case 'P':
        return 'info';
      case 'C':
        return 'warning';
      case 'U':
        return 'error';
      case 'M':
        return 'secondary';
      default:
        return 'default';
    }
  };

  const getDifficulteText = (niveau: number) => {
    switch (niveau) {
      case 1:
        return 'Facile';
      case 2:
        return 'Moyenne';
      case 3:
        return 'Difficile';
      case 4:
        return 'Très difficile';
      default:
        return 'Non définie';
    }
  };

  const getDifficulteColor = (niveau: number) => {
    switch (niveau) {
      case 1:
        return 'success';
      case 2:
        return 'info';
      case 3:
        return 'warning';
      case 4:
        return 'error';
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
          <InterventionIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
          <Typography variant="h4" component="h1">
            Gestion des Interventions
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
            Nouvelle Intervention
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
                <TableCell>Code</TableCell>
                <TableCell>Description</TableCell>
                <TableCell>Type</TableCell>
                <TableCell>Difficulté</TableCell>
                <TableCell>Durée (min)</TableCell>
                <TableCell>Coût</TableCell>
                <TableCell>Actions</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {interventions.map((intervention) => (
                <TableRow key={intervention.CODE_INTER}>
                  <TableCell>{intervention.CODE_INTER}</TableCell>
                  <TableCell>{intervention.DESC_INTER}</TableCell>
                  <TableCell>
                    <Chip
                      label={getTypeText(intervention.TYPE_INTER)}
                      color={getTypeColor(intervention.TYPE_INTER) as any}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>
                    <Chip
                      label={getDifficulteText(intervention.NIVEAU_DIFFICULTE)}
                      color={getDifficulteColor(intervention.NIVEAU_DIFFICULTE) as any}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>{intervention.DUREE_PREVUE}</TableCell>
                  <TableCell>{intervention.COUT_PREVU} €</TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(intervention)}
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      color="error"
                      onClick={() => handleDelete(intervention.CODE_INTER)}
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
          {editingIntervention ? 'Modifier l\'Intervention' : 'Nouvelle Intervention'}
        </DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Code Intervention"
                value={formData.CODE_INTER || ''}
                onChange={(e) => setFormData({ ...formData, CODE_INTER: e.target.value })}
              />
              <FormControl fullWidth>
                <InputLabel>Type</InputLabel>
                <Select
                  value={formData.TYPE_INTER}
                  label="Type"
                  onChange={(e) => setFormData({ ...formData, TYPE_INTER: e.target.value })}
                >
                  <MenuItem value="P">Préventive</MenuItem>
                  <MenuItem value="C">Corrective</MenuItem>
                  <MenuItem value="U">Urgente</MenuItem>
                  <MenuItem value="M">Modification</MenuItem>
                </Select>
              </FormControl>
            </Box>
            <TextField
              fullWidth
              label="Description"
              value={formData.DESC_INTER}
              onChange={(e) => setFormData({ ...formData, DESC_INTER: e.target.value })}
              multiline
              rows={3}
              sx={{ mb: 2 }}
            />
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <FormControl fullWidth>
                <InputLabel>Niveau de Difficulté</InputLabel>
                <Select
                  value={formData.NIVEAU_DIFFICULTE}
                  label="Niveau de Difficulté"
                  onChange={(e) => setFormData({ ...formData, NIVEAU_DIFFICULTE: e.target.value })}
                >
                  <MenuItem value={1}>Facile</MenuItem>
                  <MenuItem value={2}>Moyenne</MenuItem>
                  <MenuItem value={3}>Difficile</MenuItem>
                  <MenuItem value={4}>Très difficile</MenuItem>
                </Select>
              </FormControl>
              <TextField
                fullWidth
                label="Durée Prévue (minutes)"
                type="number"
                value={formData.DUREE_PREVUE}
                onChange={(e) => setFormData({ ...formData, DUREE_PREVUE: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Coût Prévu (€)"
                type="number"
                value={formData.COUT_PREVU}
                onChange={(e) => setFormData({ ...formData, COUT_PREVU: e.target.value })}
              />
              <TextField
                fullWidth
                label="Procédure"
                value={formData.PROCEDURE}
                onChange={(e) => setFormData({ ...formData, PROCEDURE: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Pièces Nécessaires"
                value={formData.PIECES_NECESSAIRES}
                onChange={(e) => setFormData({ ...formData, PIECES_NECESSAIRES: e.target.value })}
              />
              <TextField
                fullWidth
                label="Observations"
                value={formData.OBSERVATIONS}
                onChange={(e) => setFormData({ ...formData, OBSERVATIONS: e.target.value })}
              />
            </Box>
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingIntervention ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>

      {/* Upload Dialog */}
      <Dialog open={uploadDialogOpen} onClose={handleCloseUploadDialog} maxWidth="sm" fullWidth>
        <DialogTitle>Importer des Interventions depuis un fichier CSV</DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Typography variant="body2" color="text.secondary" sx={{ mb: 2 }}>
              Format attendu: CODE_INTER, DESC_INTER, TYPE_INTER, NIVEAU_DIFFICULTE, DUREE_PREVUE, COUT_PREVU, PROCEDURE, PIECES_NECESSAIRES, OBSERVATIONS
            </Typography>
            
            <Box sx={{ mb: 2 }}>
              <Button
                variant="outlined"
                size="small"
                onClick={() => {
                  const link = document.createElement('a');
                  link.href = '/sample_interventions.csv';
                  link.download = 'sample_interventions.csv';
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
              <strong>Types d'intervention:</strong> P (Préventive), C (Corrective), U (Urgente), M (Modification)<br/>
              <strong>Niveau de difficulté:</strong> 1 (Facile), 2 (Moyenne), 3 (Difficile), 4 (Très difficile)<br/>
              <strong>Durée:</strong> en minutes<br/>
              <strong>Coût:</strong> en euros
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

export default Interventions;
