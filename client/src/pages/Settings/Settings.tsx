import React, { useState } from 'react';
import {
  Box,
  Typography,
  Paper,
  Grid,
  Card,
  CardContent,
  Switch,
  FormControlLabel,
  TextField,
  Button,
  Divider,
  Alert,
  List,
  ListItem,
  ListItemText,
  ListItemIcon,
  Select,
  MenuItem,
  FormControl,
  InputLabel
} from '@mui/material';
import {
  Settings as SettingsIcon,
  Notifications as NotificationIcon,
  Security as SecurityIcon,
  Storage as StorageIcon,
  Language as LanguageIcon,
  Save as SaveIcon
} from '@mui/icons-material';

const Settings: React.FC = () => {
  const [settings, setSettings] = useState({
    notifications: {
      email: true,
      push: false,
      sms: false,
      maintenance_alerts: true,
      equipment_downtime: true,
      intervention_updates: true
    },
    security: {
      two_factor_auth: false,
      session_timeout: 30,
      password_expiry: 90,
      max_login_attempts: 5
    },
    system: {
      language: 'fr',
      timezone: 'Europe/Paris',
      date_format: 'DD/MM/YYYY',
      time_format: '24h',
      auto_backup: true,
      backup_frequency: 'daily'
    },
    maintenance: {
      auto_scheduling: true,
      preventive_maintenance_reminder: 7,
      equipment_status_check: true,
      cost_tracking: true
    }
  });

  const [saved, setSaved] = useState(false);

  const handleSettingChange = (category: string, setting: string, value: any) => {
    setSettings(prev => ({
      ...prev,
      [category]: {
        ...prev[category as keyof typeof prev],
        [setting]: value
      }
    }));
  };

  const handleSave = () => {
    // Simulate saving settings
    console.log('Saving settings:', settings);
    setSaved(true);
    setTimeout(() => setSaved(false), 3000);
  };

  return (
    <Box>
      <Box display="flex" alignItems="center" mb={3}>
        <SettingsIcon sx={{ fontSize: 32, mr: 2, color: 'primary.main' }} />
        <Typography variant="h4" component="h1">
          Paramètres du Système
        </Typography>
      </Box>

      {saved && (
        <Alert severity="success" sx={{ mb: 2 }}>
          Paramètres sauvegardés avec succès!
        </Alert>
      )}

      <Grid container spacing={3}>
        {/* Notifications */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Box display="flex" alignItems="center" mb={2}>
              <NotificationIcon sx={{ mr: 1, color: 'primary.main' }} />
              <Typography variant="h6">Notifications</Typography>
            </Box>
            <List>
              <ListItem>
                <ListItemText primary="Notifications par email" />
                <Switch
                  checked={settings.notifications.email}
                  onChange={(e) => handleSettingChange('notifications', 'email', e.target.checked)}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Notifications push" />
                <Switch
                  checked={settings.notifications.push}
                  onChange={(e) => handleSettingChange('notifications', 'push', e.target.checked)}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Alertes de maintenance" />
                <Switch
                  checked={settings.notifications.maintenance_alerts}
                  onChange={(e) => handleSettingChange('notifications', 'maintenance_alerts', e.target.checked)}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Arrêts d'équipements" />
                <Switch
                  checked={settings.notifications.equipment_downtime}
                  onChange={(e) => handleSettingChange('notifications', 'equipment_downtime', e.target.checked)}
                />
              </ListItem>
            </List>
          </Paper>
        </Grid>

        {/* Security */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Box display="flex" alignItems="center" mb={2}>
              <SecurityIcon sx={{ mr: 1, color: 'primary.main' }} />
              <Typography variant="h6">Sécurité</Typography>
            </Box>
            <List>
              <ListItem>
                <ListItemText primary="Authentification à deux facteurs" />
                <Switch
                  checked={settings.security.two_factor_auth}
                  onChange={(e) => handleSettingChange('security', 'two_factor_auth', e.target.checked)}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Délai d'expiration de session (minutes)" />
                <TextField
                  type="number"
                  value={settings.security.session_timeout}
                  onChange={(e) => handleSettingChange('security', 'session_timeout', parseInt(e.target.value))}
                  size="small"
                  sx={{ width: 80 }}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Expiration du mot de passe (jours)" />
                <TextField
                  type="number"
                  value={settings.security.password_expiry}
                  onChange={(e) => handleSettingChange('security', 'password_expiry', parseInt(e.target.value))}
                  size="small"
                  sx={{ width: 80 }}
                />
              </ListItem>
            </List>
          </Paper>
        </Grid>

        {/* System */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Box display="flex" alignItems="center" mb={2}>
              <StorageIcon sx={{ mr: 1, color: 'primary.main' }} />
              <Typography variant="h6">Système</Typography>
            </Box>
            <Box sx={{ mb: 2 }}>
              <FormControl fullWidth size="small" sx={{ mb: 2 }}>
                <InputLabel>Langue</InputLabel>
                <Select
                  value={settings.system.language}
                  label="Langue"
                  onChange={(e) => handleSettingChange('system', 'language', e.target.value)}
                >
                  <MenuItem value="fr">Français</MenuItem>
                  <MenuItem value="en">English</MenuItem>
                  <MenuItem value="es">Español</MenuItem>
                </Select>
              </FormControl>
              <FormControl fullWidth size="small" sx={{ mb: 2 }}>
                <InputLabel>Fuseau horaire</InputLabel>
                <Select
                  value={settings.system.timezone}
                  label="Fuseau horaire"
                  onChange={(e) => handleSettingChange('system', 'timezone', e.target.value)}
                >
                  <MenuItem value="Europe/Paris">Europe/Paris</MenuItem>
                  <MenuItem value="UTC">UTC</MenuItem>
                  <MenuItem value="America/New_York">America/New_York</MenuItem>
                </Select>
              </FormControl>
              <FormControl fullWidth size="small" sx={{ mb: 2 }}>
                <InputLabel>Format de date</InputLabel>
                <Select
                  value={settings.system.date_format}
                  label="Format de date"
                  onChange={(e) => handleSettingChange('system', 'date_format', e.target.value)}
                >
                  <MenuItem value="DD/MM/YYYY">DD/MM/YYYY</MenuItem>
                  <MenuItem value="MM/DD/YYYY">MM/DD/YYYY</MenuItem>
                  <MenuItem value="YYYY-MM-DD">YYYY-MM-DD</MenuItem>
                </Select>
              </FormControl>
            </Box>
            <FormControlLabel
              control={
                <Switch
                  checked={settings.system.auto_backup}
                  onChange={(e) => handleSettingChange('system', 'auto_backup', e.target.checked)}
                />
              }
              label="Sauvegarde automatique"
            />
          </Paper>
        </Grid>

        {/* Maintenance */}
        <Grid item xs={12} md={6}>
          <Paper sx={{ p: 3 }}>
            <Box display="flex" alignItems="center" mb={2}>
              <SettingsIcon sx={{ mr: 1, color: 'primary.main' }} />
              <Typography variant="h6">Maintenance</Typography>
            </Box>
            <List>
              <ListItem>
                <ListItemText primary="Planification automatique" />
                <Switch
                  checked={settings.maintenance.auto_scheduling}
                  onChange={(e) => handleSettingChange('maintenance', 'auto_scheduling', e.target.checked)}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Vérification du statut des équipements" />
                <Switch
                  checked={settings.maintenance.equipment_status_check}
                  onChange={(e) => handleSettingChange('maintenance', 'equipment_status_check', e.target.checked)}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Suivi des coûts" />
                <Switch
                  checked={settings.maintenance.cost_tracking}
                  onChange={(e) => handleSettingChange('maintenance', 'cost_tracking', e.target.checked)}
                />
              </ListItem>
              <ListItem>
                <ListItemText primary="Rappel maintenance préventive (jours)" />
                <TextField
                  type="number"
                  value={settings.maintenance.preventive_maintenance_reminder}
                  onChange={(e) => handleSettingChange('maintenance', 'preventive_maintenance_reminder', parseInt(e.target.value))}
                  size="small"
                  sx={{ width: 80 }}
                />
              </ListItem>
            </List>
          </Paper>
        </Grid>
      </Grid>

      {/* Save Button */}
      <Box sx={{ mt: 3, textAlign: 'center' }}>
        <Button
          variant="contained"
          size="large"
          startIcon={<SaveIcon />}
          onClick={handleSave}
        >
          Sauvegarder les Paramètres
        </Button>
      </Box>
    </Box>
  );
};

export default Settings;
