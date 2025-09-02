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
  InputLabel
} from '@mui/material';
import {
  Build as EquipmentIcon,
  Add as AddIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Upload as UploadIcon,
  Download as DownloadIcon
} from '@mui/icons-material';
import { equipmentService } from '../../services/api';

interface Equipment {
  CODE_BAR: string;
  DESC_EQUI: string;
  CODE_A: string;
  CODE_FAM: string;
  DATE_ACQUISITION: string;
  DATE_MISE_SERVICE: string;
  PRIX_ACQUISITION: number;
  ETAT_FONCTIONNEMENT: string;
  CRITICITE: number;
  FABRICANT: string;
  MODELE: string;
  NUMERO_SERIE?: string;
  created_at?: string;
  updated_at?: string;
}

const Equipements: React.FC = () => {
  const [equipments, setEquipments] = useState<Equipment[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [openDialog, setOpenDialog] = useState(false);
  const [editingEquipment, setEditingEquipment] = useState<Equipment | null>(null);
  const [formData, setFormData] = useState({
    CODE_BAR: '',
    DESC_EQUI: '',
    CODE_A: '',
    CODE_FAM: '',
    DATE_ACQUISITION: '',
    DATE_MISE_SERVICE: '',
    PRIX_ACQUISITION: '',
    ETAT_FONCTIONNEMENT: 'F',
    CRITICITE: '1',
    FABRICANT: '',
    MODELE: '',
    NUMERO_SERIE: ''
  });
  const [uploading, setUploading] = useState(false);
  const [uploadError, setUploadError] = useState('');
  const [uploadSuccess, setUploadSuccess] = useState('');

  useEffect(() => {
    fetchEquipments();
  }, []);

  const fetchEquipments = async () => {
    try {
      setLoading(true);
      const response = await equipmentService.getEquipements();
      
      // Handle paginated response - extract equipments from response.data.data
      if (response && response.success && response.data) {
        if (typeof response.data === 'object' && 'data' in response.data && Array.isArray(response.data.data)) {
          // Paginated response
          setEquipments(response.data.data);
        } else if (Array.isArray(response.data)) {
          // Non-paginated response
          setEquipments(response.data);
        } else {
          console.warn('Unexpected equipments response format:', response);
          setEquipments([]);
        }
      } else {
        console.warn('Unexpected equipments response format:', response);
        setEquipments([]);
      }
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des équipements');
    } finally {
      setLoading(false);
    }
  };

  const handleOpenDialog = (equipment?: Equipment) => {
    if (equipment) {
      setEditingEquipment(equipment);
      setFormData({
        CODE_BAR: equipment.CODE_BAR,
        DESC_EQUI: equipment.DESC_EQUI,
        CODE_A: equipment.CODE_A,
        CODE_FAM: equipment.CODE_FAM,
        DATE_ACQUISITION: equipment.DATE_ACQUISITION,
        DATE_MISE_SERVICE: equipment.DATE_MISE_SERVICE,
        PRIX_ACQUISITION: equipment.PRIX_ACQUISITION.toString(),
        ETAT_FONCTIONNEMENT: equipment.ETAT_FONCTIONNEMENT,
        CRITICITE: equipment.CRITICITE.toString(),
        FABRICANT: equipment.FABRICANT,
        MODELE: equipment.MODELE,
        NUMERO_SERIE: equipment.NUMERO_SERIE || ''
      });
    } else {
      setEditingEquipment(null);
      setFormData({
        CODE_BAR: '',
        DESC_EQUI: '',
        CODE_A: '',
        CODE_FAM: '',
        DATE_ACQUISITION: '',
        DATE_MISE_SERVICE: '',
        PRIX_ACQUISITION: '',
        ETAT_FONCTIONNEMENT: 'F',
        CRITICITE: '1',
        FABRICANT: '',
        MODELE: '',
        NUMERO_SERIE: ''
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingEquipment(null);
    setFormData({
      CODE_BAR: '',
      DESC_EQUI: '',
              CODE_A: '',
        CODE_FAM: '',
        DATE_ACQUISITION: '',
        DATE_MISE_SERVICE: '',
        PRIX_ACQUISITION: '',
        ETAT_FONCTIONNEMENT: 'F',
        CRITICITE: '1',
        FABRICANT: '',
        MODELE: '',
        NUMERO_SERIE: ''
    });
  };

  const handleSubmit = async () => {
    try {
      // Convert form data to proper types for API
      const apiData = {
        ...formData,
        PRIX_ACQUISITION: parseFloat(formData.PRIX_ACQUISITION) || 0,
        CRITICITE: parseInt(formData.CRITICITE, 10) || 1
      };

      if (editingEquipment) {
        await equipmentService.updateEquipement(editingEquipment.CODE_BAR, apiData);
      } else {
        await equipmentService.createEquipement(apiData);
      }
      handleCloseDialog();
      fetchEquipments();
    } catch (err: any) {
      setError(err.message || 'Erreur lors de la sauvegarde');
    }
  };

  const handleDelete = async (id: string) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cet équipement ?')) {
      try {
        await equipmentService.deleteEquipement(id);
        fetchEquipments();
      } catch (err: any) {
        setError(err.message || 'Erreur lors de la suppression');
      }
    }
  };

  const handleFileUpload = async (event: React.ChangeEvent<HTMLInputElement>) => {
    const file = event.target.files?.[0];
    if (!file) return;

    // Validate file type
    if (!file.name.endsWith('.csv') && !file.name.endsWith('.xlsx') && !file.name.endsWith('.xls')) {
      setUploadError('Veuillez sélectionner un fichier CSV ou Excel valide');
      return;
    }

    try {
      setUploading(true);
      setUploadError('');
      setUploadSuccess('');

      await equipmentService.uploadEquipements(file);
      
      setUploadSuccess('Équipements importés avec succès !');
      fetchEquipments(); // Refresh the list
      
      // Clear the file input
      event.target.value = '';
    } catch (err: any) {
      setUploadError(err.message || 'Erreur lors de l\'importation');
    } finally {
      setUploading(false);
    }
  };

  const handleDownloadSample = () => {
    const csvContent = `CODE_BAR,DESC_EQUI,CODE_A,CODE_FAM,DATE_ACQUISITION,DATE_MISE_SERVICE,PRIX_ACQUISITION,ETAT_FONCTIONNEMENT,CRITICITE,FABRICANT,MODELE,NUMERO_SERIE
EQ001,Chaudière haute pression,AT001,CHAU,2023-01-15,2023-02-01,150000.00,F,3,ChaudTech,HP-1000,CH001-2023-001
EQ002,Pompe centrifuge principale,AT002,POMP,2023-03-10,2023-03-20,45000.00,F,2,PumpCorp,CP-500,PC002-2023-001
EQ003,Échangeur de chaleur,AT003,ECHG,2023-02-28,2023-03-15,75000.00,F,3,HeatEx,HE-800,HE003-2023-001`;

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'sample_equipements.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'F':
        return 'success';
      case 'M':
        return 'warning';
      case 'NF':
        return 'error';
      case 'H':
        return 'default';
      default:
        return 'default';
    }
  };

  const getStatusText = (status: string) => {
    switch (status) {
      case 'F':
        return 'Fonctionnel';
      case 'M':
        return 'Maintenance';
      case 'NF':
        return 'Non Fonctionnel';
      case 'H':
        return 'Hors Service';
      default:
        return status;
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
          <EquipmentIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
          <Typography variant="h4" component="h1">
            Gestion des Équipements
          </Typography>
        </Box>
        <Box sx={{ display: 'flex', gap: 2 }}>
          <Button
            variant="outlined"
            startIcon={<DownloadIcon />}
            onClick={handleDownloadSample}
          >
            Télécharger Modèle
          </Button>
          <Button
            variant="contained"
            startIcon={uploading ? <CircularProgress size={20} /> : <UploadIcon />}
            component="label"
            disabled={uploading}
          >
            {uploading ? 'Importation...' : 'Importer CSV/Excel'}
            <input
              type="file"
              hidden
              accept=".csv,.xlsx,.xls"
              onChange={handleFileUpload}
            />
          </Button>
          <Button
            variant="contained"
            startIcon={<AddIcon />}
            onClick={() => handleOpenDialog()}
          >
            Nouvel Équipement
          </Button>
        </Box>
      </Box>

      <Box sx={{ mb: 3, p: 2, bgcolor: 'grey.50', borderRadius: 1 }}>
        <Typography variant="body2" color="text.secondary">
          <strong>Format d'importation :</strong> Utilisez un fichier CSV avec les colonnes suivantes : 
          CODE_BAR, DESC_EQUI, CODE_A, CODE_FAM, DATE_ACQUISITION, DATE_MISE_SERVICE, PRIX_ACQUISITION, 
          ETAT_FONCTIONNEMENT (F/M/NF/H), CRITICITE (1-5), FABRICANT, MODELE, NUMERO_SERIE. 
          Téléchargez le modèle pour voir un exemple.
        </Typography>
      </Box>

      {error && (
        <Alert severity="error" sx={{ mb: 2 }}>
          {error}
        </Alert>
      )}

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

      <Paper>
        <TableContainer>
          <Table>
            <TableHead>
              <TableRow>
                <TableCell>Code Barre</TableCell>
                <TableCell>Description</TableCell>
                <TableCell>Famille</TableCell>
                <TableCell>Marque/Modèle</TableCell>
                <TableCell>N° Série</TableCell>
                <TableCell>Atelier</TableCell>
                <TableCell>État</TableCell>
                <TableCell>Actions</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {equipments.map((equipment) => (
                <TableRow key={equipment.CODE_BAR}>
                  <TableCell>{equipment.CODE_BAR}</TableCell>
                  <TableCell>{equipment.DESC_EQUI}</TableCell>
                  <TableCell>{equipment.CODE_FAM}</TableCell>
                  <TableCell>{`${equipment.FABRICANT} ${equipment.MODELE}`}</TableCell>
                  <TableCell>{equipment.NUMERO_SERIE || '-'}</TableCell>
                  <TableCell>{equipment.CODE_A}</TableCell>
                                     <TableCell>
                     <Chip
                       label={getStatusText(equipment.ETAT_FONCTIONNEMENT)}
                       color={getStatusColor(equipment.ETAT_FONCTIONNEMENT) as any}
                       size="small"
                     />
                   </TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(equipment)}
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      color="error"
                      onClick={() => handleDelete(equipment.CODE_BAR)}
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
          {editingEquipment ? 'Modifier l\'Équipement' : 'Nouvel Équipement'}
        </DialogTitle>
        <DialogContent>
          <Box sx={{ pt: 2 }}>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Code Barre"
                value={formData.CODE_BAR}
                onChange={(e) => setFormData({ ...formData, CODE_BAR: e.target.value })}
              />
              <TextField
                fullWidth
                label="Description"
                value={formData.DESC_EQUI}
                onChange={(e) => setFormData({ ...formData, DESC_EQUI: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Code Atelier"
                value={formData.CODE_A}
                onChange={(e) => setFormData({ ...formData, CODE_A: e.target.value })}
              />
              <TextField
                fullWidth
                label="Code Famille"
                value={formData.CODE_FAM}
                onChange={(e) => setFormData({ ...formData, CODE_FAM: e.target.value })}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Date d'Acquisition"
                type="date"
                value={formData.DATE_ACQUISITION}
                onChange={(e) => setFormData({ ...formData, DATE_ACQUISITION: e.target.value })}
                InputLabelProps={{ shrink: true }}
              />
              <TextField
                fullWidth
                label="Date de Mise en Service"
                type="date"
                value={formData.DATE_MISE_SERVICE}
                onChange={(e) => setFormData({ ...formData, DATE_MISE_SERVICE: e.target.value })}
                InputLabelProps={{ shrink: true }}
              />
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                                 label="Prix d'Acquisition"
                 type="number"
                 value={formData.PRIX_ACQUISITION}
                 onChange={(e) => setFormData({ ...formData, PRIX_ACQUISITION: e.target.value })}
              />
              <FormControl fullWidth>
                <InputLabel>Criticité</InputLabel>
                <Select
                  value={formData.CRITICITE}
                  label="Criticité"
                  onChange={(e) => setFormData({ ...formData, CRITICITE: e.target.value })}
                >
                  <MenuItem value={1}>1</MenuItem>
                  <MenuItem value={2}>2</MenuItem>
                  <MenuItem value={3}>3</MenuItem>
                  <MenuItem value={4}>4</MenuItem>
                  <MenuItem value={5}>5</MenuItem>
                </Select>
              </FormControl>
            </Box>
            <Box sx={{ display: 'flex', gap: 2, mb: 2 }}>
              <TextField
                fullWidth
                label="Fabricant"
                value={formData.FABRICANT}
                onChange={(e) => setFormData({ ...formData, FABRICANT: e.target.value })}
              />
              <TextField
                fullWidth
                label="Modèle"
                value={formData.MODELE}
                onChange={(e) => setFormData({ ...formData, MODELE: e.target.value })}
              />
            </Box>
            <TextField
              fullWidth
              label="Numéro de Série"
              value={formData.NUMERO_SERIE}
              onChange={(e) => setFormData({ ...formData, NUMERO_SERIE: e.target.value })}
            />
            <Box sx={{ display: 'flex', gap: 2, mt: 2 }}>
              <FormControl fullWidth>
                <InputLabel>État de Fonctionnement</InputLabel>
                <Select
                  value={formData.ETAT_FONCTIONNEMENT}
                  label="État de Fonctionnement"
                  onChange={(e) => setFormData({ ...formData, ETAT_FONCTIONNEMENT: e.target.value })}
                >
                                     <MenuItem value="F">Fonctionnel</MenuItem>
                   <MenuItem value="M">Maintenance</MenuItem>
                   <MenuItem value="NF">Non Fonctionnel</MenuItem>
                   <MenuItem value="H">Hors Service</MenuItem>
                </Select>
              </FormControl>
            </Box>
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingEquipment ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>
    </Box>
  );
};

export default Equipements;
