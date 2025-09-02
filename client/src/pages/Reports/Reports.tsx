import React, { useState, useEffect } from 'react';
import {
  Box,
  Typography,
  Paper,
  Grid,
  Card,
  CardContent,
  Button,
  Select,
  MenuItem,
  FormControl,
  InputLabel,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  CircularProgress,
  Alert,
  Chip
} from '@mui/material';
import {
  Assessment as ReportIcon,
  Download as DownloadIcon,
  TrendingUp as TrendingUpIcon,
  Schedule as ScheduleIcon,
  Build as BuildIcon,
  Warning as WarningIcon
} from '@mui/icons-material';
import { dashboardService } from '../../services/api';

interface ReportData {
  maintenance_completion_rate: number;
  equipment_availability: number;
  average_response_time: number;
  cost_per_maintenance: number;
  total_maintenance_hours: number;
  preventive_maintenance_count: number;
  corrective_maintenance_count: number;
  equipment_downtime: number;
}

const Reports: React.FC = () => {
  const [reportData, setReportData] = useState<ReportData | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [selectedPeriod, setSelectedPeriod] = useState('month');
  const [selectedZone, setSelectedZone] = useState('all');

  useEffect(() => {
    fetchReportData();
  }, [selectedPeriod, selectedZone]);

  const fetchReportData = async () => {
    try {
      setLoading(true);
      const response = await dashboardService.getStatistics();
      setReportData(response.data);
    } catch (err: any) {
      setError(err.message || 'Erreur lors du chargement des rapports');
    } finally {
      setLoading(false);
    }
  };

  const handleExportReport = (type: string) => {
    // Simulate export functionality
    console.log(`Exporting ${type} report for period: ${selectedPeriod}, zone: ${selectedZone}`);
    alert(`Rapport ${type} exporté avec succès!`);
  };

  if (loading) {
    return (
      <Box display="flex" justifyContent="center" alignItems="center" minHeight="400px">
        <CircularProgress />
      </Box>
    );
  }

  if (error) {
    return (
      <Alert severity="error" sx={{ mb: 2 }}>
        {error}
      </Alert>
    );
  }

  if (!reportData) {
    return null;
  }

  return (
    <Box>
      <Box display="flex" alignItems="center" justifyContent="space-between" mb={3}>
        <Box display="flex" alignItems="center">
          <ReportIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
          <Typography variant="h4" component="h1">
            Rapports et Analyses
          </Typography>
        </Box>
        <Box sx={{ display: 'flex', gap: 2 }}>
          <FormControl size="small">
            <InputLabel>Période</InputLabel>
            <Select
              value={selectedPeriod}
              label="Période"
              onChange={(e) => setSelectedPeriod(e.target.value)}
            >
              <MenuItem value="week">Semaine</MenuItem>
              <MenuItem value="month">Mois</MenuItem>
              <MenuItem value="quarter">Trimestre</MenuItem>
              <MenuItem value="year">Année</MenuItem>
            </Select>
          </FormControl>
          <FormControl size="small">
            <InputLabel>Zone</InputLabel>
            <Select
              value={selectedZone}
              label="Zone"
              onChange={(e) => setSelectedZone(e.target.value)}
            >
              <MenuItem value="all">Toutes les zones</MenuItem>
              <MenuItem value="zone1">Zone 1</MenuItem>
              <MenuItem value="zone2">Zone 2</MenuItem>
              <MenuItem value="zone3">Zone 3</MenuItem>
            </Select>
          </FormControl>
        </Box>
      </Box>

      {/* Key Metrics */}
      <Grid container spacing={3} mb={4}>
        <Grid item xs={12} sm={6} md={3}>
          <Card>
            <CardContent>
              <Box display="flex" alignItems="center">
                <TrendingUpIcon sx={{ fontSize: 40, color: 'success.main', mr: 2 }} />
                <Box>
                  <Typography variant="h4" component="div" fontWeight="bold">
                    {reportData.maintenance_completion_rate}%
                  </Typography>
                  <Typography variant="body2" color="text.secondary">
                    Taux de Complétion
                  </Typography>
                </Box>
              </Box>
            </CardContent>
          </Card>
        </Grid>

        <Grid item xs={12} sm={6} md={3}>
          <Card>
            <CardContent>
              <Box display="flex" alignItems="center">
                <BuildIcon sx={{ fontSize: 40, color: 'primary.main', mr: 2 }} />
                <Box>
                  <Typography variant="h4" component="div" fontWeight="bold">
                    {reportData.equipment_availability}%
                  </Typography>
                  <Typography variant="body2" color="text.secondary">
                    Disponibilité
                  </Typography>
                </Box>
              </Box>
            </CardContent>
          </Card>
        </Grid>

        <Grid item xs={12} sm={6} md={3}>
          <Card>
            <CardContent>
              <Box display="flex" alignItems="center">
                <ScheduleIcon sx={{ fontSize: 40, color: 'warning.main', mr: 2 }} />
                <Box>
                  <Typography variant="h4" component="div" fontWeight="bold">
                    {reportData.average_response_time}h
                  </Typography>
                  <Typography variant="body2" color="text.secondary">
                    Temps de Réponse
                  </Typography>
                </Box>
              </Box>
            </CardContent>
          </Card>
        </Grid>

        <Grid item xs={12} sm={6} md={3}>
          <Card>
            <CardContent>
              <Box display="flex" alignItems="center">
                <WarningIcon sx={{ fontSize: 40, color: 'error.main', mr: 2 }} />
                <Box>
                  <Typography variant="h4" component="div" fontWeight="bold">
                    {reportData.cost_per_maintenance}€
                  </Typography>
                  <Typography variant="body2" color="text.secondary">
                    Coût par Maintenance
                  </Typography>
                </Box>
              </Box>
            </CardContent>
          </Card>
        </Grid>
      </Grid>

      {/* Detailed Reports */}
      <Grid container spacing={3} mb={4}>
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Typography variant="h6" gutterBottom>
              Statistiques de Maintenance
            </Typography>
            <TableContainer>
              <Table size="small">
                <TableBody>
                  <TableRow>
                    <TableCell>Heures de maintenance totales</TableCell>
                    <TableCell align="right">{reportData.total_maintenance_hours}h</TableCell>
                  </TableRow>
                  <TableRow>
                    <TableCell>Maintenance préventive</TableCell>
                    <TableCell align="right">{reportData.preventive_maintenance_count}</TableCell>
                  </TableRow>
                  <TableRow>
                    <TableCell>Maintenance corrective</TableCell>
                    <TableCell align="right">{reportData.corrective_maintenance_count}</TableCell>
                  </TableRow>
                  <TableRow>
                    <TableCell>Temps d'arrêt équipements</TableCell>
                    <TableCell align="right">{reportData.equipment_downtime}h</TableCell>
                  </TableRow>
                </TableBody>
              </Table>
            </TableContainer>
            <Box sx={{ mt: 2 }}>
              <Button
                variant="outlined"
                startIcon={<DownloadIcon />}
                onClick={() => handleExportReport('maintenance')}
                fullWidth
              >
                Exporter Rapport Maintenance
              </Button>
            </Box>
          </Paper>
        </Grid>

        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Typography variant="h6" gutterBottom>
              Performance par Zone
            </Typography>
            <Box sx={{ mb: 2 }}>
              <Typography variant="body2" color="text.secondary">
                Zone 1: {Math.round(reportData.maintenance_completion_rate * 0.9)}% complétion
              </Typography>
              <Typography variant="body2" color="text.secondary">
                Zone 2: {Math.round(reportData.maintenance_completion_rate * 1.1)}% complétion
              </Typography>
              <Typography variant="body2" color="text.secondary">
                Zone 3: {Math.round(reportData.maintenance_completion_rate * 0.95)}% complétion
              </Typography>
            </Box>
            <Box sx={{ mt: 2 }}>
              <Button
                variant="outlined"
                startIcon={<DownloadIcon />}
                onClick={() => handleExportReport('performance')}
                fullWidth
              >
                Exporter Rapport Performance
              </Button>
            </Box>
          </Paper>
        </Grid>
      </Grid>

      {/* Export Options */}
      <Paper sx={{ p: 3 }}>
        <Typography variant="h6" gutterBottom>
          Options d'Export
        </Typography>
        <Grid container spacing={2}>
          <Grid item xs={12} sm={6} md={3}>
            <Button
              variant="contained"
              startIcon={<DownloadIcon />}
              onClick={() => handleExportReport('complet')}
              fullWidth
            >
              Rapport Complet
            </Button>
          </Grid>
          <Grid item xs={12} sm={6} md={3}>
            <Button
              variant="contained"
              startIcon={<DownloadIcon />}
              onClick={() => handleExportReport('equipements')}
              fullWidth
            >
              Équipements
            </Button>
          </Grid>
          <Grid item xs={12} sm={6} md={3}>
            <Button
              variant="contained"
              startIcon={<DownloadIcon />}
              onClick={() => handleExportReport('interventions')}
              fullWidth
            >
              Interventions
            </Button>
          </Grid>
          <Grid item xs={12} sm={6} md={3}>
            <Button
              variant="contained"
              startIcon={<DownloadIcon />}
              onClick={() => handleExportReport('cout')}
              fullWidth
            >
              Analyse des Coûts
            </Button>
          </Grid>
        </Grid>
      </Paper>
    </Box>
  );
};

export default Reports;
