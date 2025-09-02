import React, { useState } from 'react';
import {
  Box,
  Drawer,
  AppBar,
  Toolbar,
  List,
  ListItem,
  ListItemButton,
  ListItemIcon,
  ListItemText,
  IconButton,
  Typography,
  Avatar,
  Menu,
  MenuItem,
  Tooltip,
  Chip,
  useTheme,
  useMediaQuery,
  Fade,
  Slide,
  Grow,
  Divider,
} from '@mui/material';
import {
  Menu as MenuIcon,
  Dashboard as DashboardIcon,
  Build as BuildIcon,
  People as PeopleIcon,
  Assignment as AssignmentIcon,
  Category as CategoryIcon,
  Work as WorkIcon,
  Notifications as NotificationsIcon,
  AccountCircle as AccountCircleIcon,
  Settings as SettingsIcon,
  Logout as LogoutIcon,
  Security as SecurityIcon,
  Info as InfoIcon,
  LocationOn as LocationIcon,
  Business as BusinessIcon,
  Engineering as EngineeringIcon,
} from '@mui/icons-material';
import { Outlet, useLocation, useNavigate } from 'react-router-dom';

// Define valid color keys for the theme palette
type ValidColorKey = 'primary' | 'secondary' | 'success' | 'warning' | 'error' | 'info';

interface MenuItemType {
  text: string;
  icon: React.ReactNode;
  path: string;
  description: string;
  color: ValidColorKey;
  category?: string;
}

const drawerWidth = 320;

const Layout: React.FC = () => {
  const [mobileOpen, setMobileOpen] = useState(false);
  const [userMenuAnchor, setUserMenuAnchor] = useState<null | HTMLElement>(null);
  const theme = useTheme();
  const isMobile = useMediaQuery(theme.breakpoints.down('md'));
  const location = useLocation();
  const navigate = useNavigate();

  const menuItems: MenuItemType[] = [
    {
      text: 'Tableau de bord',
      icon: <DashboardIcon />,
      path: '/',
      description: 'Vue d\'ensemble du système',
      color: 'primary',
      category: 'main',
    },
    {
      text: 'Familles',
      icon: <CategoryIcon />,
      path: '/familles',
      description: 'Gestion des familles d\'équipements',
      color: 'secondary',
      category: 'equipment',
    },
    {
      text: 'Équipements',
      icon: <EngineeringIcon />,
      path: '/equipements',
      description: 'Gestion du parc d\'équipements',
      color: 'success',
      category: 'equipment',
    },
    {
      text: 'Zones',
      icon: <LocationIcon />,
      path: '/zones',
      description: 'Gestion des zones géographiques',
      color: 'info',
      category: 'organization',
    },
    {
      text: 'Ateliers',
      icon: <BusinessIcon />,
      path: '/ateliers',
      description: 'Gestion des ateliers de maintenance',
      color: 'warning',
      category: 'organization',
    },
    {
      text: 'Interventions',
      icon: <BuildIcon />,
      path: '/interventions',
      description: 'Suivi des interventions de maintenance',
      color: 'success',
      category: 'operations',
    },
    {
      text: 'Employés',
      icon: <PeopleIcon />,
      path: '/employes',
      description: 'Gestion du personnel',
      color: 'info',
      category: 'hr',
    },
    {
      text: 'OTs',
      icon: <AssignmentIcon />,
      path: '/ots',
      description: 'Ordres de travail',
      color: 'warning',
      category: 'operations',
    },
    {
      text: 'Charges Employés',
      icon: <WorkIcon />,
      path: '/employe-charges',
      description: 'Affectation des employés',
      color: 'error',
      category: 'hr',
    },
  ];

  const getCurrentPageTitle = () => {
    const currentItem = menuItems.find(item => item.path === location.pathname);
    return currentItem ? currentItem.text : 'Tableau de bord';
  };

  const getCurrentPageDescription = () => {
    const currentItem = menuItems.find(item => item.path === location.pathname);
    return currentItem ? currentItem.description : 'Vue d\'ensemble du système';
  };

  const handleDrawerToggle = () => {
    setMobileOpen(!mobileOpen);
  };

  const handleUserMenuOpen = (event: React.MouseEvent<HTMLElement>) => {
    setUserMenuAnchor(event.currentTarget);
  };

  const handleUserMenuClose = () => {
    setUserMenuAnchor(null);
  };

  const handleLogout = () => {
    // Handle logout logic here
    handleUserMenuClose();
    navigate('/login');
  };

  const groupedMenuItems = menuItems.reduce((acc, item) => {
    const category = item.category || 'other';
    if (!acc[category]) {
      acc[category] = [];
    }
    acc[category].push(item);
    return acc;
  }, {} as Record<string, MenuItemType[]>);

  const categoryLabels: Record<string, string> = {
    main: 'Navigation principale',
    equipment: 'Gestion équipements',
    organization: 'Organisation',
    operations: 'Opérations',
    hr: 'Ressources humaines',
  };

  const drawer = (
    <Box sx={{ height: '100%', display: 'flex', flexDirection: 'column' }}>
      {/* Header */}
      <Box
        sx={{
          background: 'linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #3b82f6 100%)',
          color: 'white',
          p: 3,
          textAlign: 'center',
          position: 'relative',
          overflow: 'hidden',
          boxShadow: '0 4px 20px rgba(30, 58, 138, 0.3)',
        }}
      >
        {/* Background Pattern */}
        <Box
          sx={{
            position: 'absolute',
            top: -20,
            right: -20,
            width: 100,
            height: 100,
            background: 'radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%)',
            borderRadius: '50%',
          }}
        />
        <Box
          sx={{
            position: 'absolute',
            bottom: -30,
            left: -30,
            width: 80,
            height: 80,
            background: 'radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%)',
            borderRadius: '50%',
          }}
        />
        
        <Box sx={{ position: 'relative', zIndex: 1 }}>
          <Box
            sx={{
              width: 64,
              height: 64,
              background: 'rgba(255,255,255,0.15)',
              borderRadius: '50%',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center',
              margin: '0 auto 16px',
              backdropFilter: 'blur(10px)',
              border: '1px solid rgba(255,255,255,0.2)',
              boxShadow: '0 8px 32px rgba(0,0,0,0.1)',
            }}
          >
            <EngineeringIcon sx={{ fontSize: 36, color: 'white' }} />
          </Box>
          <Typography variant="h6" sx={{ fontWeight: 800, mb: 1, letterSpacing: '0.5px' }}>
            Maintenance Pro
          </Typography>
          <Typography variant="body2" sx={{ opacity: 0.9, fontWeight: 500 }}>
            Système de gestion intégré
          </Typography>
        </Box>
      </Box>

      {/* Navigation */}
      <Box sx={{ flex: 1, p: 2, overflowY: 'auto' }}>
        {Object.entries(groupedMenuItems).map(([category, items]) => (
          <Box key={category} sx={{ mb: 3 }}>
            {category !== 'main' && (
              <Typography
                variant="overline"
                sx={{
                  display: 'block',
                  color: 'text.secondary',
                  fontWeight: 600,
                  fontSize: '0.7rem',
                  textTransform: 'uppercase',
                  letterSpacing: '1px',
                  mb: 1.5,
                  px: 1,
                }}
              >
                {categoryLabels[category]}
              </Typography>
            )}
            <List sx={{ p: 0 }}>
              {items.map((item, index) => {
                const isActive = location.pathname === item.path;
                const colorPalette = theme.palette[item.color];
                
                return (
                  <Grow key={item.text} in timeout={300 + index * 100}>
                    <ListItem disablePadding sx={{ mb: 0.5 }}>
                      <Tooltip
                        title={item.description}
                        placement="right"
                        TransitionComponent={Fade}
                        arrow
                      >
                        <ListItemButton
                          onClick={() => {
                            navigate(item.path);
                            if (isMobile) setMobileOpen(false);
                          }}
                          sx={{
                            borderRadius: 2,
                            py: 1.5,
                            px: 2,
                            '&.Mui-selected': {
                              background: `linear-gradient(135deg, ${colorPalette.main}08 0%, ${colorPalette.light}15 100%)`,
                              color: colorPalette.main,
                              border: `1px solid ${colorPalette.main}20`,
                              '&:hover': {
                                background: `linear-gradient(135deg, ${colorPalette.main}12 0%, ${colorPalette.light}20 100%)`,
                              },
                            },
                            '&:hover': {
                              background: `linear-gradient(135deg, ${colorPalette.main}05 0%, ${colorPalette.light}10 100%)`,
                              transform: 'translateX(3px)',
                            },
                            transition: 'all 0.2s ease-in-out',
                          }}
                          selected={isActive}
                        >
                          <ListItemIcon
                            sx={{
                              color: isActive ? colorPalette.main : 'text.secondary',
                              minWidth: 36,
                              '& .MuiSvgIcon-root': {
                                fontSize: '1.25rem',
                              },
                            }}
                          >
                            {item.icon}
                          </ListItemIcon>
                          <ListItemText
                            primary={item.text}
                            primaryTypographyProps={{
                              fontWeight: isActive ? 600 : 500,
                              fontSize: '0.9rem',
                              color: isActive ? colorPalette.main : 'text.primary',
                            }}
                          />
                          {isActive && (
                            <Chip
                              label="Actif"
                              size="small"
                              sx={{
                                backgroundColor: colorPalette.main,
                                color: 'white',
                                fontSize: '0.65rem',
                                height: 18,
                                fontWeight: 600,
                                '& .MuiChip-label': {
                                  px: 1,
                                },
                              }}
                            />
                          )}
                        </ListItemButton>
                      </Tooltip>
                    </ListItem>
                  </Grow>
                );
              })}
            </List>
            {category !== 'main' && <Divider sx={{ mt: 2, opacity: 0.3 }} />}
          </Box>
        ))}
      </Box>

      {/* Footer */}
      <Box
        sx={{
          p: 2.5,
          borderTop: '1px solid rgba(0,0,0,0.06)',
          background: 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)',
        }}
      >
        <Box sx={{ textAlign: 'center', mb: 2 }}>
          <Typography variant="caption" color="text.secondary" display="block" sx={{ fontWeight: 500 }}>
            Version 2.1.0
          </Typography>
          <Typography variant="caption" color="text.secondary" display="block">
            © 2024 Maintenance Pro
          </Typography>
        </Box>
        <Box sx={{ display: 'flex', justifyContent: 'center', gap: 1 }}>
          <Tooltip title="Sécurité" TransitionComponent={Fade}>
            <IconButton 
              size="small" 
              sx={{ 
                color: 'text.secondary',
                '&:hover': { 
                  color: 'primary.main',
                  backgroundColor: 'primary.main',
                  '& .MuiSvgIcon-root': { color: 'white' }
                },
                transition: 'all 0.2s ease-in-out',
              }}
            >
              <SecurityIcon fontSize="small" />
            </IconButton>
          </Tooltip>
          <Tooltip title="À propos" TransitionComponent={Fade}>
            <IconButton 
              size="small" 
              sx={{ 
                color: 'text.secondary',
                '&:hover': { 
                  color: 'primary.main',
                  backgroundColor: 'primary.main',
                  '& .MuiSvgIcon-root': { color: 'white' }
                },
                transition: 'all 0.2s ease-in-out',
              }}
            >
              <InfoIcon fontSize="small" />
            </IconButton>
          </Tooltip>
        </Box>
      </Box>
    </Box>
  );

  return (
    <Box sx={{ display: 'flex' }}>
      {/* App Bar */}
      <AppBar
        position="fixed"
        sx={{
          width: { md: `calc(100% - ${drawerWidth}px)` },
          ml: { md: `${drawerWidth}px` },
          background: 'rgba(255, 255, 255, 0.95)',
          backdropFilter: 'blur(20px)',
          borderBottom: '1px solid rgba(0, 0, 0, 0.06)',
          boxShadow: '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
          zIndex: theme.zIndex.drawer + 1,
        }}
      >
        <Toolbar sx={{ minHeight: 72 }}>
          <IconButton
            color="inherit"
            aria-label="open drawer"
            edge="start"
            onClick={handleDrawerToggle}
            sx={{ 
              mr: 2, 
              display: { md: 'none' },
              color: 'text.primary',
              '&:hover': {
                backgroundColor: 'primary.main',
                color: 'white',
              },
              transition: 'all 0.2s ease-in-out',
            }}
          >
            <MenuIcon />
          </IconButton>

          <Box sx={{ flex: 1 }}>
            <Typography
              variant="h5"
              sx={{
                fontWeight: 700,
                background: 'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)',
                backgroundClip: 'text',
                WebkitBackgroundClip: 'text',
                WebkitTextFillColor: 'transparent',
                mb: 0.5,
                letterSpacing: '-0.5px',
              }}
            >
              {getCurrentPageTitle()}
            </Typography>
            <Typography variant="body2" color="text.secondary" sx={{ fontWeight: 500 }}>
              {getCurrentPageDescription()}
            </Typography>
          </Box>

          <Box sx={{ display: 'flex', alignItems: 'center', gap: 1 }}>
            <Tooltip title="Notifications" TransitionComponent={Fade}>
              <IconButton
                sx={{
                  color: 'text.secondary',
                  '&:hover': { 
                    color: 'primary.main',
                    backgroundColor: 'primary.main',
                    '& .MuiSvgIcon-root': { color: 'white' }
                  },
                  transition: 'all 0.2s ease-in-out',
                }}
              >
                <NotificationsIcon />
              </IconButton>
            </Tooltip>

            <Tooltip title="Paramètres" TransitionComponent={Fade}>
              <IconButton
                sx={{
                  color: 'text.secondary',
                  '&:hover': { 
                    color: 'primary.main',
                    backgroundColor: 'primary.main',
                    '& .MuiSvgIcon-root': { color: 'white' }
                  },
                  transition: 'all 0.2s ease-in-out',
                }}
              >
                <SettingsIcon />
              </IconButton>
            </Tooltip>

            <Tooltip title="Profil utilisateur" TransitionComponent={Fade}>
              <IconButton
                onClick={handleUserMenuOpen}
                sx={{
                  color: 'text.secondary',
                  '&:hover': { 
                    color: 'primary.main',
                    backgroundColor: 'primary.main',
                    '& .MuiSvgIcon-root': { color: 'white' }
                  },
                  transition: 'all 0.2s ease-in-out',
                }}
              >
                <Avatar
                  sx={{
                    width: 40,
                    height: 40,
                    background: 'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)',
                    color: 'white',
                    fontWeight: 600,
                    border: '2px solid rgba(255,255,255,0.2)',
                    boxShadow: '0 4px 12px rgba(30, 58, 138, 0.3)',
                  }}
                >
                  AP
                </Avatar>
              </IconButton>
            </Tooltip>
          </Box>
        </Toolbar>
      </AppBar>

      {/* User Menu */}
      <Menu
        anchorEl={userMenuAnchor}
        open={Boolean(userMenuAnchor)}
        onClose={handleUserMenuClose}
        TransitionComponent={Slide}
        transitionDuration={200}
        PaperProps={{
          sx: {
            mt: 1,
            minWidth: 220,
            borderRadius: 2,
            boxShadow: '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
            border: '1px solid rgba(0, 0, 0, 0.06)',
            background: 'rgba(255, 255, 255, 0.95)',
            backdropFilter: 'blur(20px)',
          },
        }}
      >
        <MenuItem onClick={handleUserMenuClose} sx={{ py: 1.5, px: 2 }}>
          <ListItemIcon>
            <AccountCircleIcon fontSize="small" sx={{ color: 'primary.main' }} />
          </ListItemIcon>
          <ListItemText
            primary="Profil"
            secondary="Gérer votre compte"
            primaryTypographyProps={{ fontWeight: 600 }}
            secondaryTypographyProps={{ fontSize: '0.8rem' }}
          />
        </MenuItem>
        <Divider sx={{ my: 0.5 }} />
        <MenuItem onClick={handleLogout} sx={{ py: 1.5, px: 2 }}>
          <ListItemIcon>
            <LogoutIcon fontSize="small" sx={{ color: 'error.main' }} />
          </ListItemIcon>
          <ListItemText
            primary="Déconnexion"
            secondary="Se déconnecter du système"
            primaryTypographyProps={{ fontWeight: 600 }}
            secondaryTypographyProps={{ fontSize: '0.8rem' }}
          />
        </MenuItem>
      </Menu>

      {/* Drawer */}
      <Box
        component="nav"
        sx={{ width: { md: drawerWidth }, flexShrink: { md: 0 } }}
      >
        <Drawer
          variant="temporary"
          open={mobileOpen}
          onClose={handleDrawerToggle}
          ModalProps={{
            keepMounted: true,
          }}
          sx={{
            display: { xs: 'block', md: 'none' },
            '& .MuiDrawer-paper': {
              boxSizing: 'border-box',
              width: drawerWidth,
            },
          }}
        >
          {drawer}
        </Drawer>
        <Drawer
          variant="permanent"
          sx={{
            display: { xs: 'none', md: 'block' },
            '& .MuiDrawer-paper': {
              boxSizing: 'border-box',
              width: drawerWidth,
              border: 'none',
              boxShadow: '2px 0 8px rgba(0, 0, 0, 0.1)',
            },
          }}
          open
        >
          {drawer}
        </Drawer>
      </Box>

      {/* Main Content */}
      <Box
        component="main"
        sx={{
          flexGrow: 1,
          p: 3,
          width: { md: `calc(100% - ${drawerWidth}px)` },
          marginTop: '72px',
          background: 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)',
          minHeight: 'calc(100vh - 72px)',
        }}
      >
        <Outlet />
      </Box>
    </Box>
  );
};

export default Layout;
