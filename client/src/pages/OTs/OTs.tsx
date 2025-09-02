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
  Assignment as OTIcon,
  Add as AddIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Upload as UploadIcon
} from '@mui/icons-material';
import { otService } from '../../services/api';

interface OT {
  N_OT: string;
  ETAT: string;
  DESC_OT: string;
  CODE_EQUI: string;
  CODE_INTER: string;
  DATE_DEBUT: string;
  DATE_DEBUT_PREV: string;
  TEMPS_ARRET: number;
  PERTE_PRO: number;
  CREATEUR: string;
  DATE_FIN: string;
  PRIORITE: number;
  DATE_RAPPORT: string;
  STATU: string;
}

const OTs: React.FC = () => {
  const [ots, setOTs] = useState<OT[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [openDialog, setOpenDialog] = useState(false);
  const [editingOT, setEditingOT] = useState<OT | null>(null);
  const [formData, setFormData] = useState({
    N_OT: '',
    ETAT: 'A',
    DESC_OT: '',
    CODE_EQUI: '',
    CODE_INTER: '',
    DATE_DEBUT: '',
    DATE_DEBUT_PREV: '',
    TEMPS_ARRET: '',
    PERTE_PRO: '',
    CREATEUR: '',
    DATE_FIN: '',
    PRIORITE: 2,
    DATE_RAPPORT: '',
    STATU: 'A'
  });

  // Upload state
  const [uploadDialogOpen, setUploadDialogOpen] = useState(false);
  const [uploadFile, setUploadFile] = useState<File | null>(null);
  const [uploading, setUploading] = useState(false);
  const [uploadError, setUploadError] = useState('');
  const [uploadSuccess, setUploadSuccess] = useState('');

  useEffect(() => {
    fetchOTs();
  }, []);

  const fetchOTs = async () => {
    try {
      setLoading(true);
      const response = await otService.getOTs();
      // Handle paginated response: response.data.data contains the actual array
      if (response.data && (response.data as any).data && Array.isArray((response.data as any).data)) {
        setOTs((response.data as any).data);
      } else if (Array.isArray(response.data)) {
        // Fallback for non-paginated response
        setOTs(response.data);
      } else {
        console.warn('Unexpected OTs response format:', response);
        setOTs([]);
      }
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des OTs');
      setOTs([]);
    } finally {
      setLoading(false);
    }
  };

  const handleOpenDialog = (ot?: OT) => {
    if (ot) {
      setEditingOT(ot);
      setFormData({
        N_OT: ot.N_OT,
        ETAT: ot.ETAT,
        DESC_OT: ot.DESC_OT,
        CODE_EQUI: ot.CODE_EQUI,
        CODE_INTER: ot.CODE_INTER,
        DATE_DEBUT: ot.DATE_DEBUT,
        DATE_DEBUT_PREV: ot.DATE_DEBUT_PREV,
        TEMPS_ARRET: ot.TEMPS_ARRET.toString(),
        PERTE_PRO: ot.PERTE_PRO.toString(),
        CREATEUR: ot.CREATEUR,
        DATE_FIN: ot.DATE_FIN,
        PRIORITE: ot.PRIORITE,
        DATE_RAPPORT: ot.DATE_RAPPORT,
        STATU: ot.STATU
      });
    } else {
      setEditingOT(null);
      setFormData({
        N_OT: '',
        ETAT: 'A',
        DESC_OT: '',
        CODE_EQUI: '',
        CODE_INTER: '',
        DATE_DEBUT: '',
        DATE_DEBUT_PREV: '',
        TEMPS_ARRET: '',
        PERTE_PRO: '',
        CREATEUR: '',
        DATE_FIN: '',
        PRIORITE: 2,
        DATE_RAPPORT: '',
        STATU: 'A'
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingOT(null);
    setFormData({
      N_OT: '',
      ETAT: 'A',
      DESC_OT: '',
      CODE_EQUI: '',
      CODE_INTER: '',
      DATE_DEBUT: '',
      DATE_DEBUT_PREV: '',
      TEMPS_ARRET: '',
      PERTE_PRO: '',
      CREATEUR: '',
      DATE_FIN: '',
      PRIORITE: 2,
      DATE_RAPPORT: '',
      STATU: 'A'
    });
  };

  const handleSubmit = async () => {
    try {
      if (editingOT) {
        await otService.updateOT(editingOT.N_OT, {
          ...formData,
          TEMPS_ARRET: parseFloat(formData.TEMPS_ARRET),
          PERTE_PRO: parseFloat(formData.PERTE_PRO),
          PRIORITE: parseInt(formData.PRIORITE.toString())
        });
      } else {
        await otService.createOT({
          ...formData,
          TEMPS_ARRET: parseFloat(formData.TEMPS_ARRET),
          PERTE_PRO: parseFloat(formData.PERTE_PRO),
          PRIORITE: parseInt(formData.PRIORITE.toString())
        });
      }
      handleCloseDialog();
      fetchOTs();
    } catch (err: any) {
      setError(err.message || 'Erreur lors de la sauvegarde');
    }
  };

  const handleDelete = async (id: string) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cet OT ?')) {
      try {
        await otService.deleteOT(id);
        fetchOTs();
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

      const response = await otService.uploadOTs(uploadFile);
      
      if (response.success) {
        setUploadSuccess(`Import réussi: ${response.data.imported} OTs importés, ${response.data.updated} mis à jour`);
        setUploadFile(null);
        // Refresh the OTs list
        fetchOTs();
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

  const getPrioriteColor = (priorite: number) => {
    switch (priorite) {
      case 1:
        return 'error';
      case 2:
        return 'warning';
      case 3:
        return 'info';
      case 4:
        return 'success';
      default:
        return 'default';
    }
  };

  const getPrioriteText = (priorite: number) => {
    switch (priorite) {
      case 1:
        return 'Critique';
      case 2:
        return 'Haute';
      case 3:
        return 'Moyenne';
      case 4:
        return 'Basse';
      default:
        return 'Non définie';
    }
  };

  const getStatutColor = (statut: string) => {
    switch (statut) {
      case 'A':
        return 'info';
      case 'P':
        return 'warning';
      case 'C':
        return 'warning';
      case 'T':
        return 'success';
      case 'X':
        return 'error';
      default:
        return 'default';
    }
  };

  const getStatutText = (statut: string) => {
    switch (statut) {
      case 'A':
        return 'Attente';
      case 'P':
        return 'Planifié';
      case 'C':
        return 'En cours';
      case 'T':
        return 'Terminé';
      case 'X':
        return 'Annulé';
      default:
        return 'Non défini';
    }
  };

  const getEtatColor = (etat: string) => {
    switch (etat) {
      case 'A':
        return 'info';
      case 'P':
        return 'warning';
      case 'C':
        return 'warning';
      case 'T':
        return 'success';
      case 'X':
        return 'error';
      default:
        return 'default';
    }
  };

  const getEtatText = (etat: string) => {
    switch (etat) {
      case 'A':
        return 'Attente';
      case 'P':
        return 'Planifié';
      case 'C':
        return 'En cours';
      case 'T':
        return 'Terminé';
      case 'X':
        return 'Annulé';
      default:
        return 'Non défini';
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
          <OTIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
          <Typography variant="h4" component="h1">
            Gestion des Ordres de Travail (OTs)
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
            Nouvel OT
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
                <TableCell>N° OT</TableCell>
                <TableCell>Description</TableCell>
                <TableCell>État</TableCell>
                <TableCell>Priorité</TableCell>
                <TableCell>Statut</TableCell>
                <TableCell>Équipement</TableCell>
                <TableCell>Date Début</TableCell>
                <TableCell>Actions</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {ots.map((ot) => (
                <TableRow key={ot.N_OT}>
                  <TableCell>{ot.N_OT}</TableCell>
                  <TableCell>{ot.DESC_OT}</TableCell>
                  <TableCell>
                    <Chip
                      label={getEtatText(ot.ETAT)}
                      color={getEtatColor(ot.ETAT) as any}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>
                    <Chip
                      label={getPrioriteText(ot.PRIORITE)}
                      color={getPrioriteColor(ot.PRIORITE) as any}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>
                    <Chip
                      label={getStatutText(ot.STATU)}
                      color={getStatutColor(ot.STATU) as any}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>{ot.CODE_EQUI}</TableCell>
                  <TableCell>{ot.DATE_DEBUT ? new Date(ot.DATE_DEBUT).toLocaleDateString() : '-'}</TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(ot)}
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      color="error"
                      onClick={() => handleDelete(ot.N_OT)}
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
          {editingOT ? 'Modifier l\'OT' : 'Nouvel OT'}
        </DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="N° OT"
                value={formData.N_OT}
                onChange={(e) => setFormData({ ...formData, N_OT: e.target.value })}
              />
              <TextField
                fullWidth
                label="Description"
                value={formData.DESC_OT}
                onChange={(e) => setFormData({ ...formData, DESC_OT: e.target.value })}
                multiline
                rows={2}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Code Équipement"
                value={formData.CODE_EQUI}
                onChange={(e) => setFormData({ ...formData, CODE_EQUI: e.target.value })}
              />
              <TextField
                fullWidth
                label="Code Intervention"
                value={formData.CODE_INTER}
                onChange={(e) => setFormData({ ...formData, CODE_INTER: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <FormControl fullWidth>
                <InputLabel>Priorité</InputLabel>
                <Select
                  value={formData.PRIORITE.toString()}
                  label="Priorité"
                  onChange={(e) => setFormData({ ...formData, PRIORITE: parseInt(e.target.value) })}
                >
                  <MenuItem value={1}>Critique</MenuItem>
                  <MenuItem value={2}>Haute</MenuItem>
                  <MenuItem value={3}>Moyenne</MenuItem>
                  <MenuItem value={4}>Basse</MenuItem>
                </Select>
              </FormControl>
              <FormControl fullWidth>
                <InputLabel>État</InputLabel>
                <Select
                  value={formData.ETAT}
                  label="État"
                  onChange={(e) => setFormData({ ...formData, ETAT: e.target.value })}
                >
                  <MenuItem value="A">Attente</MenuItem>
                  <MenuItem value="P">Planifié</MenuItem>
                  <MenuItem value="C">En cours</MenuItem>
                  <MenuItem value="T">Terminé</MenuItem>
                  <MenuItem value="X">Annulé</MenuItem>
                </Select>
              </FormControl>
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <FormControl fullWidth>
                <InputLabel>Statut</InputLabel>
                <Select
                  value={formData.STATU}
                  label="Statut"
                  onChange={(e) => setFormData({ ...formData, STATU: e.target.value })}
                >
                  <MenuItem value="A">Attente</MenuItem>
                  <MenuItem value="P">Planifié</MenuItem>
                  <MenuItem value="C">En cours</MenuItem>
                  <MenuItem value="T">Terminé</MenuItem>
                  <MenuItem value="X">Annulé</MenuItem>
                </Select>
              </FormControl>
              <TextField
                fullWidth
                label="Créateur"
                value={formData.CREATEUR}
                onChange={(e) => setFormData({ ...formData, CREATEUR: e.target.value })}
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
                label="Date de Début Prévue"
                type="date"
                value={formData.DATE_DEBUT_PREV}
                onChange={(e) => setFormData({ ...formData, DATE_DEBUT_PREV: e.target.value })}
                InputLabelProps={{ shrink: true }}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Date de Fin"
                type="date"
                value={formData.DATE_FIN}
                onChange={(e) => setFormData({ ...formData, DATE_FIN: e.target.value })}
                InputLabelProps={{ shrink: true }}
              />
              <TextField
                fullWidth
                label="Temps d'Arrêt (heures)"
                type="number"
                value={formData.TEMPS_ARRET}
                onChange={(e) => setFormData({ ...formData, TEMPS_ARRET: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Perte de Production (€)"
                type="number"
                value={formData.PERTE_PRO}
                onChange={(e) => setFormData({ ...formData, PERTE_PRO: e.target.value })}
              />
              <TextField
                fullWidth
                label="Date Rapport"
                type="date"
                value={formData.DATE_RAPPORT}
                onChange={(e) => setFormData({ ...formData, DATE_RAPPORT: e.target.value })}
                InputLabelProps={{ shrink: true }}
              />
            </Box>
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingOT ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>

      {/* Upload Dialog */}
      <Dialog open={uploadDialogOpen} onClose={handleCloseUploadDialog} maxWidth="sm" fullWidth>
        <DialogTitle>Importer des Ordres de Travail depuis un fichier CSV</DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Typography variant="body2" color="text.secondary" sx={{ mb: 2 }}>
              Format attendu: N_OT, DESC_OT, CODE_EQUI, CODE_INTER, ETAT, DATE_DEBUT, DATE_DEBUT_PREV, DATE_FIN, PRIORITE, CREATEUR, TEMPS_ARRET, PERTE_PRO, STATU, DATE_RAPPORT
            </Typography>
            
            <Box sx={{ mb: 2 }}>
              <Button
                variant="outlined"
                size="small"
                onClick={() => {
                  const link = document.createElement('a');
                  link.href = '/sample_ots.csv';
                  link.download = 'sample_ots.csv';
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
              <strong>État/Statut:</strong> A (Attente), P (Planifié), C (En cours), T (Terminé), X (Annulé)<br/>
              <strong>Priorité:</strong> 1 (Critique), 2 (Haute), 3 (Moyenne), 4 (Basse)<br/>
              <strong>Dates:</strong> Format DD/MM/YYYY, YYYY-MM-DD, ou DD-MM-YYYY<br/>
              <strong>Champs requis:</strong> N° OT, Description, Code Équipement, Code Intervention<br/>
              <strong>Note:</strong> Les équipements, interventions et employés référencés doivent exister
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

export default OTs;
