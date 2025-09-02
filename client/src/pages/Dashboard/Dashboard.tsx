import React, { useState, useEffect } from 'react';
import {
  Box,
  Typography,
  Card,
  CardContent,
  Grid,
  List,
  ListItem,
  ListItemText,
  ListItemIcon,
  Chip,
  Avatar,
  IconButton,
  Tooltip,
  Fade,
  Grow,
  Slide,
  useTheme,
  LinearProgress,
} from '@mui/material';
import {
  CheckCircle as CheckCircleIcon,
  Error as ErrorIcon,
  Info as InfoIcon,
  Notifications as NotificationsIcon,
  Refresh as RefreshIcon,
  TrendingUp as TrendingUpIcon,
  TrendingDown as TrendingDownIcon,
  Remove as RemoveIcon,
  Speed as SpeedIcon,
  Build as BuildIcon,
  People as PeopleIcon,
  Assignment as AssignmentIcon,
  Category as CategoryIcon,
  Work as WorkIcon,
} from '@mui/icons-material';

// Define valid color keys for the theme palette
type ValidColorKey = 'primary' | 'secondary' | 'success' | 'warning' | 'error' | 'info';

interface DashboardData {
  summary: {
    totalFamilles: number;
    totalInterventions: number;
    totalEmployes: number;
    totalOTs: number;
    totalEmployeCharges: number;
  };
  quickStats: {
    interventionsEnCours: number;
    interventionsTerminees: number;
    otsEnRetard: number;
    otsTermines: number;
  };
  alerts: Array<{
    id: string;
    message: string;
    priority: 'low' | 'medium' | 'high' | 'critical';
    timestamp: string;
  }>;
  recentActivity: Array<{
    id: string;
    action: string;
    entity: string;
    timestamp: string;
    user: string;
  }>;
}

const Dashboard: React.FC = () => {
  const [dashboardData, setDashboardData] = useState<DashboardData | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const theme = useTheme();

  const getColorPalette = (colorKey: ValidColorKey) => {
    return theme.palette[colorKey];
  };

  const getAlertIcon = (priority: string) => {
    switch (priority) {
      case 'critical':
        return <ErrorIcon color="error" />;
      case 'high':
        return <ErrorIcon color="warning" />;
      case 'medium':
        return <InfoIcon color="info" />;
      default:
        return <CheckCircleIcon color="success" />;
    }
  };

  const getPriorityColor = (priority: string): ValidColorKey => {
    switch (priority) {
      case 'critical':
        return 'error';
      case 'high':
        return 'warning';
      case 'medium':
        return 'info';
      default:
        return 'success';
    }
  };

  const fetchDashboardData = async () => {
    try {
      setRefreshing(true);
      // Simulate API call
      await new Promise(resolve => setTimeout(resolve, 1000));
      
      const mockData: DashboardData = {
        summary: {
          totalFamilles: 24,
          totalInterventions: 156,
          totalEmployes: 89,
          totalOTs: 67,
          totalEmployeCharges: 234,
        },
        quickStats: {
          interventionsEnCours: 23,
          interventionsTerminees: 133,
          otsEnRetard: 8,
          otsTermines: 59,
        },
        alerts: [
          {
            id: '1',
            message: 'Intervention critique sur équipement principal',
            priority: 'critical',
            timestamp: '2024-01-15T10:30:00Z',
          },
          {
            id: '2',
            message: 'OT en retard depuis 3 jours',
            priority: 'high',
            timestamp: '2024-01-15T09:15:00Z',
          },
          {
            id: '3',
            message: 'Maintenance préventive programmée',
            priority: 'medium',
            timestamp: '2024-01-15T08:45:00Z',
          },
        ],
        recentActivity: [
          {
            id: '1',
            action: 'Création',
            entity: 'Intervention #INT-001',
            timestamp: '2024-01-15T10:00:00Z',
            user: 'Admin',
          },
          {
            id: '2',
            action: 'Mise à jour',
            entity: 'OT #OT-045',
            timestamp: '2024-01-15T09:30:00Z',
            user: 'Technicien',
          },
          {
            id: '3',
            action: 'Suppression',
            entity: 'Famille #FAM-012',
            timestamp: '2024-01-15T09:00:00Z',
            user: 'Manager',
          },
        ],
      };
      
      setDashboardData(mockData);
    } catch (error) {
      console.error('Error fetching dashboard data:', error);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useEffect(() => {
    fetchDashboardData();
  }, []);

  if (loading) {
    return (
      <Box display="flex" justifyContent="center" alignItems="center" minHeight="400px">
        <Typography variant="h6" color="text.secondary">
          Chargement du tableau de bord...
        </Typography>
      </Box>
    );
  }

  if (!dashboardData) {
    return (
      <Box display="flex" justifyContent="center" alignItems="center" minHeight="400px">
        <Typography variant="h6" color="error">
          Erreur lors du chargement des données
        </Typography>
      </Box>
    );
  }

  // StatCard Component
  const StatCard: React.FC<{
    title: string;
    value: number;
    icon: React.ReactNode;
    color: ValidColorKey;
    trend?: { value: number; direction: 'up' | 'down' | 'neutral' };
  }> = ({ title, value, icon, color, trend }) => {
    const colorPalette = getColorPalette(color);
    
    return (
      <Card
        sx={{
          height: '100%',
          background: `linear-gradient(135deg, ${colorPalette.main}08 0%, ${colorPalette.light}15 100%)`,
          border: `1px solid ${colorPalette.main}20`,
          position: 'relative',
          overflow: 'hidden',
        }}
      >
        {/* Background Pattern */}
        <Box
          sx={{
            position: 'absolute',
            top: -50,
            right: -50,
            width: 100,
            height: 100,
            background: `radial-gradient(circle, ${colorPalette.main}10 0%, transparent 70%)`,
            zIndex: 1,
          }}
        />

        <CardContent sx={{ p: 3, position: 'relative', zIndex: 2 }}>
          <Box display="flex" alignItems="center" justifyContent="space-between" mb={2}>
            <Typography variant="h6" color="text.secondary" fontWeight={600}>
              {title}
            </Typography>
            <Avatar
              sx={{
                width: 56,
                height: 56,
                borderRadius: '50%',
                background: `linear-gradient(135deg, ${colorPalette.main} 0%, ${colorPalette.light} 100%)`,
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                color: 'white',
                boxShadow: `0 8px 16px ${colorPalette.main}40`,
              }}
            >
              {icon}
            </Avatar>
          </Box>

          <Typography variant="h3" fontWeight={700} color={colorPalette.main} mb={1}>
            {value.toLocaleString()}
          </Typography>

          {trend && (
            <Box display="flex" alignItems="center" gap={1}>
              {trend.direction === 'up' && <TrendingUpIcon color="success" />}
              {trend.direction === 'down' && <TrendingDownIcon color="error" />}
              {trend.direction === 'neutral' && <RemoveIcon color="action" />}
              <Typography variant="body2" color="text.secondary">
                {trend.value > 0 ? '+' : ''}{trend.value}% ce mois
              </Typography>
            </Box>
          )}
        </CardContent>
      </Card>
    );
  };

  // ProgressCard Component
  const ProgressCard: React.FC<{
    title: string;
    current: number;
    total: number;
    icon: React.ReactNode;
    color: ValidColorKey;
  }> = ({ title, current, total, icon, color }) => {
    const colorPalette = getColorPalette(color);
    const percentage = total > 0 ? (current / total) * 100 : 0;
    
    return (
      <Card
        sx={{
          height: '100%',
          background: `linear-gradient(135deg, ${colorPalette.main}08 0%, ${colorPalette.light}15 100%)`,
          border: `1px solid ${colorPalette.main}20`,
          position: 'relative',
          overflow: 'hidden',
        }}
      >
        <CardContent sx={{ p: 3 }}>
          <Box display="flex" alignItems="center" gap={2} mb={2}>
            <Avatar
              sx={{
                width: 48,
                height: 48,
                borderRadius: '50%',
                background: `linear-gradient(135deg, ${colorPalette.main} 0%, ${colorPalette.light} 100%)`,
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                color: 'white',
                mr: 2,
                boxShadow: `0 6px 12px ${colorPalette.main}40`,
              }}
            >
              {icon}
            </Avatar>
            <Box>
              <Typography variant="h6" fontWeight={600} color="text.primary">
                {title}
              </Typography>
              <Typography variant="body2" color="text.secondary">
                {current} sur {total}
              </Typography>
            </Box>
          </Box>

          <Box sx={{ mb: 1 }}>
            <Box display="flex" justifyContent="space-between" mb={1}>
              <Typography variant="body2" color="text.secondary">
                Progression
              </Typography>
              <Typography variant="body2" fontWeight={600}>
                {Math.round(percentage)}%
              </Typography>
            </Box>
            <LinearProgress
              variant="determinate"
              value={percentage}
              sx={{
                height: 8,
                borderRadius: 4,
                backgroundColor: `${colorPalette.main}20`,
                '& .MuiLinearProgress-bar': {
                  borderRadius: 4,
                  background: `linear-gradient(90deg, ${colorPalette.main} 0%, ${colorPalette.light} 100%)`,
                },
              }}
            />
          </Box>
        </CardContent>
      </Card>
    );
  };

  return (
    <Box>
      {/* Header */}
      <Box display="flex" alignItems="center" justifyContent="space-between" mb={4}>
        <Box>
          <Typography variant="h4" fontWeight={700} mb={1}>
            Tableau de bord
          </Typography>
          <Typography variant="body1" color="text.secondary">
            Vue d'ensemble de votre système de maintenance
          </Typography>
        </Box>
        <Tooltip title="Actualiser" TransitionComponent={Fade}>
          <IconButton
            onClick={fetchDashboardData}
            disabled={refreshing}
            sx={{
              background: 'rgba(0,0,0,0.04)',
              '&:hover': { background: 'rgba(0,0,0,0.08)' },
            }}
          >
            <RefreshIcon />
          </IconButton>
        </Tooltip>
      </Box>

      {/* Summary Cards */}
      <Grid container spacing={3} mb={4}>
        <Grid item xs={12} sm={6} md={2.4}>
          <StatCard
            title="Familles"
            value={dashboardData.summary.totalFamilles}
            icon={<CategoryIcon />}
            color="primary"
            trend={{ value: 12, direction: 'up' }}
          />
        </Grid>
        <Grid item xs={12} sm={6} md={2.4}>
          <StatCard
            title="Interventions"
            value={dashboardData.summary.totalInterventions}
            icon={<BuildIcon />}
            color="success"
            trend={{ value: 8, direction: 'up' }}
          />
        </Grid>
        <Grid item xs={12} sm={6} md={2.4}>
          <StatCard
            title="Employés"
            value={dashboardData.summary.totalEmployes}
            icon={<PeopleIcon />}
            color="info"
            trend={{ value: 3, direction: 'up' }}
          />
        </Grid>
        <Grid item xs={12} sm={6} md={2.4}>
          <StatCard
            title="OTs"
            value={dashboardData.summary.totalOTs}
            icon={<AssignmentIcon />}
            color="warning"
            trend={{ value: -5, direction: 'down' }}
          />
        </Grid>
        <Grid item xs={12} sm={6} md={2.4}>
          <StatCard
            title="Charges"
            value={dashboardData.summary.totalEmployeCharges}
            icon={<WorkIcon />}
            color="secondary"
            trend={{ value: 15, direction: 'up' }}
          />
        </Grid>
      </Grid>

      {/* Quick Stats and Alerts */}
      <Grid container spacing={3} mb={4}>
        <Grid item xs={12} md={6}>
          <Typography variant="h6" fontWeight={600} mb={2}>
            Statistiques rapides
          </Typography>
          <Grid container spacing={2}>
            <Grid item xs={6}>
              <ProgressCard
                title="Interventions en cours"
                current={dashboardData.quickStats.interventionsEnCours}
                total={dashboardData.summary.totalInterventions}
                icon={<BuildIcon />}
                color="warning"
              />
            </Grid>
            <Grid item xs={6}>
              <ProgressCard
                title="OTs en retard"
                current={dashboardData.quickStats.otsEnRetard}
                total={dashboardData.summary.totalOTs}
                icon={<AssignmentIcon />}
                color="error"
              />
            </Grid>
          </Grid>
        </Grid>

        <Grid item xs={12} md={6}>
          <Typography variant="h6" fontWeight={600} mb={2}>
            Alertes récentes
          </Typography>
          <Card>
            <CardContent sx={{ p: 2 }}>
              <List>
                {dashboardData.alerts.map((alert, index) => (
                  <Grow key={alert.id} in timeout={300 + index * 100}>
                    <ListItem
                      sx={{
                        px: 2,
                        py: 1.5,
                        borderRadius: 2,
                        mb: 1,
                        background: 'rgba(0,0,0,0.02)',
                        '&:last-child': { mb: 0 },
                      }}
                    >
                      <ListItemIcon sx={{ minWidth: 40 }}>
                        <Avatar
                          sx={{
                            width: 32,
                            height: 32,
                            background: `linear-gradient(135deg, ${getColorPalette(getPriorityColor(alert.priority)).main} 0%, ${getColorPalette(getPriorityColor(alert.priority)).light} 100%)`,
                            color: 'white',
                          }}
                        >
                          {getAlertIcon(alert.priority)}
                        </Avatar>
                      </ListItemIcon>
                      <ListItemText
                        primary={alert.message}
                        secondary={new Date(alert.timestamp).toLocaleString()}
                        primaryTypographyProps={{ fontWeight: 600, fontSize: '0.9rem' }}
                        secondaryTypographyProps={{ fontSize: '0.8rem' }}
                      />
                      <Chip
                        label={alert.priority}
                        size="small"
                        color={getPriorityColor(alert.priority) as any}
                        sx={{ height: 20, fontSize: '0.7rem' }}
                      />
                    </ListItem>
                  </Grow>
                ))}
              </List>
            </CardContent>
          </Card>
        </Grid>
      </Grid>

      {/* Recent Activity */}
      <Typography variant="h6" fontWeight={600} mb={2}>
        Activité récente
      </Typography>
      <Card>
        <CardContent sx={{ p: 2 }}>
          <List>
            {dashboardData.recentActivity.map((activity, index) => (
              <Slide key={activity.id} direction="up" in timeout={400 + index * 100}>
                <ListItem
                  sx={{
                    px: 2,
                    py: 1.5,
                    borderRadius: 2,
                    mb: 1,
                    '&:last-child': { mb: 0 },
                    '&:hover': {
                      background: 'rgba(0,0,0,0.02)',
                    },
                  }}
                >
                  <ListItemIcon sx={{ minWidth: 40 }}>
                    <Avatar
                      sx={{
                        width: 32,
                        height: 32,
                        background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                        color: 'white',
                        fontSize: '0.8rem',
                      }}
                    >
                      {activity.user.charAt(0)}
                    </Avatar>
                  </ListItemIcon>
                  <ListItemText
                    primary={`${activity.action} - ${activity.entity}`}
                    secondary={`${activity.user} • ${new Date(activity.timestamp).toLocaleString()}`}
                    primaryTypographyProps={{ fontWeight: 600, fontSize: '0.9rem' }}
                    secondaryTypographyProps={{ fontSize: '0.8rem' }}
                  />
                </ListItem>
              </Slide>
            ))}
          </List>
        </CardContent>
      </Card>
    </Box>
  );
};

export default Dashboard;
