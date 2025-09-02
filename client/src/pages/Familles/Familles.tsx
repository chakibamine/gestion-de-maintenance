import React, { useState, useEffect } from 'react';
import {
  Box,
  Typography,
  Button,
  Paper,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  TablePagination,
  Dialog,
  DialogTitle,
  DialogContent,
  DialogActions,
  TextField,
  FormControl,
  InputLabel,
  Select,
  MenuItem,
  IconButton,
  Alert,
  CircularProgress,
  Chip
} from '@mui/material';
import {
  Category as FamilleIcon,
  Add as AddIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Upload as UploadIcon,
  Download as DownloadIcon
} from '@mui/icons-material';
import { familleService } from '../../services/api';

interface Famille {
  CODE_FAM: string;
  DESC_FAM: string;
  CATEGORIE: string;
  CRITICITE: number;
  OBSERVATIONS?: string;
}

const Familles: React.FC = () => {
  const [familles, setFamilles] = useState<Famille[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(15);
  const [total, setTotal] = useState(0);
  const [openDialog, setOpenDialog] = useState(false);
  const [editingFamille, setEditingFamille] = useState<Famille | null>(null);
  const [formData, setFormData] = useState({
    CODE_FAM: '',
    DESC_FAM: '',
    CATEGORIE: '',
    CRITICITE: 1,
    OBSERVATIONS: ''
  });
  const [uploading, setUploading] = useState(false);
  const [uploadError, setUploadError] = useState('');
  const [uploadSuccess, setUploadSuccess] = useState('');

  useEffect(() => {
    fetchFamilles();
  }, [page, rowsPerPage]);

  const fetchFamilles = async () => {
    try {
      setLoading(true);
      const response = await familleService.getFamilles({
        page: page + 1,
        per_page: rowsPerPage
      });
      
      if (response.success) {
        setFamilles(response.data.data);
        setTotal(response.data.total);
      } else {
        setError(response.message || 'Erreur lors du chargement des familles');
      }
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des familles');
    } finally {
      setLoading(false);
    }
  };

  const handleOpenDialog = (famille?: Famille) => {
    if (famille) {
      setEditingFamille(famille);
      setFormData({
        CODE_FAM: famille.CODE_FAM,
        DESC_FAM: famille.DESC_FAM,
        CATEGORIE: famille.CATEGORIE,
        CRITICITE: famille.CRITICITE,
        OBSERVATIONS: famille.OBSERVATIONS || ''
      });
    } else {
      setEditingFamille(null);
      setFormData({
        CODE_FAM: '',
        DESC_FAM: '',
        CATEGORIE: '',
        CRITICITE: 1,
        OBSERVATIONS: ''
      });
    }
    setOpenDialog(true);
  };

  const handleCloseDialog = () => {
    setOpenDialog(false);
    setEditingFamille(null);
    setFormData({
      CODE_FAM: '',
      DESC_FAM: '',
      CATEGORIE: '',
      CRITICITE: 1,
      OBSERVATIONS: ''
    });
  };

  const handleSubmit = async () => {
    try {
      if (editingFamille) {
        await familleService.updateFamille(editingFamille.CODE_FAM, formData);
      } else {
        await familleService.createFamille(formData);
      }
      handleCloseDialog();
      fetchFamilles();
    } catch (err: any) {
      setError(err.message || 'Erreur lors de la sauvegarde');
    }
  };

  const handleDelete = async (codeFam: string) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cette famille ?')) {
      try {
        await familleService.deleteFamille(codeFam);
        fetchFamilles();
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

      await familleService.uploadFamilles(file);
      
      setUploadSuccess('Familles importées avec succès !');
      fetchFamilles(); // Refresh the list
      
      // Clear the file input
      event.target.value = '';
    } catch (err: any) {
      setUploadError(err.message || 'Erreur lors de l\'importation');
    } finally {
      setUploading(false);
    }
  };

  const handleDownloadSample = () => {
    const csvContent = 'CODE_FAM,DESC_FAM,CATEGORIE,CRITICITE,OBSERVATIONS\nCHAU,Chaudières et Chaudronnerie,Équipements Thermiques,3,Équipements de chauffage et chaudronnerie\nPOMP,Pompes et Systèmes Hydrauliques,Équipements Mécaniques,2,Systèmes de pompage et hydraulique';
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'sample_familles.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  const getCriticiteText = (criticite: number) => {
    switch (criticite) {
      case 1: return 'Faible';
      case 2: return 'Moyenne';
      case 3: return 'Élevée';
      case 4: return 'Critique';
      case 5: return 'Très Critique';
      default: return 'Non définie';
    }
  };

  const getCriticiteColor = (criticite: number) => {
    switch (criticite) {
      case 1: return 'success';
      case 2: return 'info';
      case 3: return 'warning';
      case 4: return 'error';
      case 5: return 'error';
      default: return 'default';
    }
  };

  if (loading && familles.length === 0) {
    return (
      <Box display="flex" justifyContent="center" alignItems="center" minHeight="400px">
        <CircularProgress />
      </Box>
    );
  }

  return (
    <Box sx={{ p: 3 }}>
      <Box display="flex" justifyContent="space-between" alignItems="center" mb={3}>
        <Typography variant="h4" component="h1" display="flex" alignItems="center" gap={1}>
          <FamilleIcon />
          Gestion des Familles d'Équipements
        </Typography>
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
            startIcon={<UploadIcon />}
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
            Nouvelle Famille
          </Button>
        </Box>
      </Box>

      <Box sx={{ mb: 3, p: 2, bgcolor: 'grey.50', borderRadius: 1 }}>
        <Typography variant="body2" color="text.secondary">
          <strong>Format d'importation :</strong> Utilisez un fichier CSV avec les colonnes suivantes : 
          CODE_FAM, DESC_FAM, CATEGORIE, CRITICITE (1-5), OBSERVATIONS. 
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

      <Paper sx={{ width: '100%', overflow: 'hidden' }}>
        <TableContainer sx={{ maxHeight: 440 }}>
          <Table stickyHeader>
            <TableHead>
              <TableRow>
                <TableCell>Code Famille</TableCell>
                <TableCell>Description</TableCell>
                <TableCell>Catégorie</TableCell>
                <TableCell>Criticité</TableCell>
                <TableCell>Observations</TableCell>
                <TableCell>Actions</TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {familles.map((famille) => (
                <TableRow key={famille.CODE_FAM} hover>
                  <TableCell>{famille.CODE_FAM}</TableCell>
                  <TableCell>{famille.DESC_FAM}</TableCell>
                  <TableCell>{famille.CATEGORIE}</TableCell>
                  <TableCell>
                    <Chip
                      label={getCriticiteText(famille.CRITICITE)}
                      color={getCriticiteColor(famille.CRITICITE) as any}
                      size="small"
                    />
                  </TableCell>
                  <TableCell>{famille.OBSERVATIONS || '-'}</TableCell>
                  <TableCell>
                    <IconButton
                      size="small"
                      onClick={() => handleOpenDialog(famille)}
                      color="primary"
                    >
                      <EditIcon />
                    </IconButton>
                    <IconButton
                      size="small"
                      onClick={() => handleDelete(famille.CODE_FAM)}
                      color="error"
                    >
                      <DeleteIcon />
                    </IconButton>
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
        <TablePagination
          rowsPerPageOptions={[15, 25, 50]}
          component="div"
          count={total}
          rowsPerPage={rowsPerPage}
          page={page}
          onPageChange={(_, newPage) => setPage(newPage)}
          onRowsPerPageChange={(event) => {
            setRowsPerPage(parseInt(event.target.value, 10));
            setPage(0);
          }}
        />
      </Paper>

      {/* Add/Edit Dialog */}
      <Dialog open={openDialog} onClose={handleCloseDialog} maxWidth="sm" fullWidth>
        <DialogTitle>
          {editingFamille ? 'Modifier la Famille' : 'Nouvelle Famille'}
        </DialogTitle>
        <DialogContent>
          <Box sx={{ display: 'flex', flexDirection: 'column', gap: 2, mt: 2 }}>
            <TextField
              label="Code Famille"
              value={formData.CODE_FAM}
              onChange={(e) => setFormData({ ...formData, CODE_FAM: e.target.value })}
              disabled={!!editingFamille}
              fullWidth
              required
            />
            <TextField
              label="Description"
              value={formData.DESC_FAM}
              onChange={(e) => setFormData({ ...formData, DESC_FAM: e.target.value })}
              fullWidth
              required
            />
            <TextField
              label="Catégorie"
              value={formData.CATEGORIE}
              onChange={(e) => setFormData({ ...formData, CATEGORIE: e.target.value })}
              fullWidth
              required
            />
            <FormControl fullWidth>
              <InputLabel>Criticité</InputLabel>
              <Select
                value={formData.CRITICITE}
                onChange={(e) => setFormData({ ...formData, CRITICITE: e.target.value as number })}
                label="Criticité"
              >
                <MenuItem value={1}>1 - Faible</MenuItem>
                <MenuItem value={2}>2 - Moyenne</MenuItem>
                <MenuItem value={3}>3 - Élevée</MenuItem>
                <MenuItem value={4}>4 - Critique</MenuItem>
                <MenuItem value={5}>5 - Très Critique</MenuItem>
              </Select>
            </FormControl>
            <TextField
              label="Observations"
              value={formData.OBSERVATIONS}
              onChange={(e) => setFormData({ ...formData, OBSERVATIONS: e.target.value })}
              fullWidth
              multiline
              rows={3}
            />
          </Box>
        </DialogContent>
        <DialogActions>
          <Button onClick={handleCloseDialog}>Annuler</Button>
          <Button onClick={handleSubmit} variant="contained">
            {editingFamille ? 'Modifier' : 'Créer'}
          </Button>
        </DialogActions>
      </Dialog>
    </Box>
  );
};

export default Familles;
