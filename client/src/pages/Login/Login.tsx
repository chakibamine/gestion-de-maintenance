import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  Box,
  TextField,
  Button,
  Typography,
  Alert,
  CircularProgress,
  Paper,
  Container,
  InputAdornment,
  IconButton,
  Fade,
  Grow,
  Slide,
  Divider,
  Grid,
} from '@mui/material';
import { 
  Lock as LockIcon, 
  Email as EmailIcon, 
  Visibility as VisibilityIcon,
  VisibilityOff as VisibilityOffIcon,
  Engineering as EngineeringIcon,
  Security as SecurityIcon,
  TrendingUp as TrendingIcon,
  Shield as ShieldIcon,
  Speed as SpeedIcon,
  CheckCircle as CheckIcon,
  Business as BusinessIcon,
  Build as BuildIcon,
  People as PeopleIcon,
  Assignment as AssignmentIcon,
} from '@mui/icons-material';
import { useAuth } from '../../contexts/AuthContext';

const Login: React.FC = () => {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const { login } = useAuth();
  const navigate = useNavigate();

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      const success = await login(email, password);
      if (success) {
        navigate('/dashboard');
      } else {
        setError('Email ou mot de passe incorrect');
      }
    } catch (err: any) {
      setError(err.message || 'Une erreur est survenue');
    } finally {
      setLoading(false);
    }
  };

  const handleTogglePasswordVisibility = () => {
    setShowPassword(!showPassword);
  };

  return (
    <Box sx={{ minHeight: '100vh', display: 'flex' }}>
      {/* Left Side - Illustration and Branding */}
      <Box
        sx={{
          flex: 1,
          background: 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)',
          display: { xs: 'none', lg: 'flex' },
          flexDirection: 'column',
          alignItems: 'center',
          justifyContent: 'center',
          position: 'relative',
          overflow: 'hidden',
          p: 4,
        }}
      >
        {/* Background Pattern */}
        <Box
          sx={{
            position: 'absolute',
            top: 0,
            left: 0,
            right: 0,
            bottom: 0,
            background: `
              radial-gradient(circle at 20% 80%, rgba(30, 58, 138, 0.03) 0%, transparent 50%),
              radial-gradient(circle at 80% 20%, rgba(59, 130, 246, 0.02) 0%, transparent 50%)
            `,
            zIndex: 1
          }}
        />

        {/* Main Illustration Container */}
        <Box sx={{ position: 'relative', zIndex: 2, textAlign: 'center' }}>
          {/* Central Illustration */}
          <Box
            sx={{
              width: 400,
              height: 300,
              position: 'relative',
              mb: 4,
            }}
          >
            {/* Person at Desk */}
            <Box
              sx={{
                position: 'absolute',
                bottom: 20,
                left: '50%',
                transform: 'translateX(-50%)',
                width: 120,
                height: 160,
                zIndex: 3,
              }}
            >
              {/* Head */}
              <Box
                sx={{
                  width: 40,
                  height: 40,
                  borderRadius: '50%',
                  background: 'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)',
                  position: 'absolute',
                  top: 0,
                  left: '50%',
                  transform: 'translateX(-50%)',
                  border: '2px solid #ffffff',
                  boxShadow: '0 4px 12px rgba(30, 58, 138, 0.3)',
                }}
              />
              {/* Body */}
              <Box
                sx={{
                  width: 80,
                  height: 100,
                  background: 'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)',
                  position: 'absolute',
                  bottom: 0,
                  left: '50%',
                  transform: 'translateX(-50%)',
                  borderRadius: '20px 20px 0 0',
                  border: '2px solid #ffffff',
                  boxShadow: '0 4px 12px rgba(30, 58, 138, 0.3)',
                }}
              />
            </Box>

            {/* Desk */}
            <Box
              sx={{
                position: 'absolute',
                bottom: 0,
                left: '50%',
                transform: 'translateX(-50%)',
                width: 200,
                height: 20,
                background: 'linear-gradient(135deg, #475569 0%, #64748b 100%)',
                borderRadius: '10px 10px 0 0',
                border: '2px solid #334155',
                boxShadow: '0 4px 12px rgba(0, 0, 0, 0.2)',
              }}
            />

            {/* Computer Screen */}
            <Box
              sx={{
                position: 'absolute',
                top: 40,
                left: '50%',
                transform: 'translateX(-50%)',
                width: 180,
                height: 120,
                background: 'linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%)',
                borderRadius: '8px',
                border: '3px solid #1e3a8a',
                boxShadow: '0 8px 24px rgba(30, 58, 138, 0.2)',
                display: 'flex',
                flexDirection: 'column',
                alignItems: 'center',
                justifyContent: 'center',
                p: 2,
              }}
            >
              {/* Screen Content */}
              <Box sx={{ display: 'flex', flexDirection: 'column', gap: 1, width: '100%' }}>
                <Box sx={{ display: 'flex', gap: 1, justifyContent: 'center' }}>
                  {[1, 2, 3].map((i) => (
                    <Box
                      key={i}
                      sx={{
                        width: 20,
                        height: 20,
                        borderRadius: '50%',
                        background: `linear-gradient(135deg, ${i === 1 ? '#ef4444' : i === 2 ? '#22c55e' : '#3b82f6'} 0%, ${i === 1 ? '#dc2626' : i === 2 ? '#16a34a' : '#2563eb'} 100%)`,
                        border: '1px solid #ffffff',
                      }}
                    />
                  ))}
                </Box>
                <Box
                  sx={{
                    width: '100%',
                    height: 8,
                    background: 'linear-gradient(90deg, #1e3a8a 0%, #3b82f6 50%, #1e40af 100%)',
                    borderRadius: '4px',
                  }}
                />
                <Box
                  sx={{
                    width: '60%',
                    height: 6,
                    background: 'linear-gradient(90deg, #64748b 0%, #94a3b8 100%)',
                    borderRadius: '3px',
                    mx: 'auto',
                  }}
                />
              </Box>
            </Box>

            {/* Charts and Data Elements */}
            <Box
              sx={{
                position: 'absolute',
                top: 20,
                right: 40,
                width: 80,
                height: 60,
                background: 'linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(34, 197, 94, 0.05) 100%)',
                borderRadius: '8px',
                border: '1px solid rgba(34, 197, 94, 0.2)',
                display: 'flex',
                flexDirection: 'column',
                alignItems: 'center',
                justifyContent: 'center',
                gap: 0.5,
              }}
            >
              {[1, 2, 3].map((i) => (
                <Box
                  key={i}
                  sx={{
                    width: `${20 + i * 8}px`,
                    height: 4,
                    background: 'linear-gradient(90deg, #22c55e 0%, #16a34a 100%)',
                    borderRadius: '2px',
                  }}
                />
              ))}
            </Box>

            {/* Plant */}
            <Box
              sx={{
                position: 'absolute',
                bottom: 40,
                left: 60,
                width: 30,
                height: 40,
                zIndex: 4,
              }}
            >
              {/* Pot */}
              <Box
                sx={{
                  width: 30,
                  height: 15,
                  background: 'linear-gradient(135deg, #a855f7 0%, #9333ea 100%)',
                  borderRadius: '15px 15px 0 0',
                  border: '1px solid #7c3aed',
                  position: 'absolute',
                  bottom: 0,
                }}
              />
              {/* Plant */}
              <Box
                sx={{
                  width: 20,
                  height: 25,
                  background: 'linear-gradient(135deg, #22c55e 0%, #16a34a 100%)',
                  borderRadius: '10px 10px 0 0',
                  position: 'absolute',
                  bottom: 15,
                  left: '50%',
                  transform: 'translateX(-50%)',
                  '&::before': {
                    content: '""',
                    position: 'absolute',
                    top: -5,
                    left: '50%',
                    transform: 'translateX(-50%)',
                    width: 16,
                    height: 20,
                    background: 'linear-gradient(135deg, #22c55e 0%, #16a34a 100%)',
                    borderRadius: '8px 8px 0 0',
                  }
                }}
              />
            </Box>
          </Box>

          {/* Branding Text */}
          <Box sx={{ textAlign: 'center', maxWidth: 500 }}>
            <Typography 
              variant="h2" 
              sx={{ 
                fontWeight: 800,
                background: 'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)',
                backgroundClip: 'text',
                WebkitBackgroundClip: 'text',
                WebkitTextFillColor: 'transparent',
                mb: 2,
                letterSpacing: '-1px',
              }}
            >
              Maintenance Pro
            </Typography>
            
            <Typography 
              variant="h5" 
              sx={{ 
                color: 'text.secondary',
                fontWeight: 500,
                mb: 3,
                letterSpacing: '0.5px',
              }}
            >
              Plateforme professionnelle de gestion
            </Typography>

            <Typography 
              variant="body1" 
              sx={{ 
                color: 'text.secondary',
                opacity: 0.8,
                lineHeight: 1.6,
                mb: 4,
              }}
            >
              Système intégré de gestion de maintenance, d'équipements et de ressources
            </Typography>

            {/* Feature Icons */}
            <Box sx={{ display: 'flex', justifyContent: 'center', gap: 3, flexWrap: 'wrap' }}>
              {[
                { icon: <SecurityIcon />, label: 'Sécurisé', color: 'success.main' },
                { icon: <SpeedIcon />, label: 'Rapide', color: 'primary.main' },
                { icon: <TrendingIcon />, label: 'Efficace', color: 'secondary.main' },
              ].map((feature, index) => (
                <Box
                  key={index}
                  sx={{
                    display: 'flex',
                    flexDirection: 'column',
                    alignItems: 'center',
                    gap: 1,
                    p: 2,
                    borderRadius: 2,
                    background: 'rgba(255, 255, 255, 0.6)',
                    border: '1px solid rgba(0, 0, 0, 0.08)',
                    minWidth: 80,
                  }}
                >
                  <Box sx={{ color: feature.color, fontSize: 24 }}>
                    {feature.icon}
                  </Box>
                  <Typography variant="caption" sx={{ fontWeight: 600, textAlign: 'center' }}>
                    {feature.label}
                  </Typography>
                </Box>
              ))}
            </Box>
          </Box>
        </Box>
      </Box>

      {/* Right Side - Login Form */}
      <Box
        sx={{
          flex: 1,
          background: 'linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #3b82f6 100%)',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          position: 'relative',
          overflow: 'hidden',
          p: 3,
        }}
      >
        {/* Background Pattern */}
        <Box
          sx={{
            position: 'absolute',
            bottom: -100,
            right: -100,
            width: 300,
            height: 300,
            borderRadius: '50%',
            background: 'radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%)',
            zIndex: 1
          }}
        />

        {/* Login Form */}
        <Container maxWidth="sm" sx={{ position: 'relative', zIndex: 2 }}>
          <Slide direction="up" in timeout={800}>
            <Paper
              elevation={24}
              sx={{
                p: 5,
                width: '100%',
                borderRadius: 3,
                background: 'rgba(255, 255, 255, 0.98)',
                backdropFilter: 'blur(30px)',
                border: '1px solid rgba(255, 255, 255, 0.4)',
                boxShadow: '0 25px 50px -12px rgba(0, 0, 0, 0.25)',
                position: 'relative',
                overflow: 'hidden',
                '&::before': {
                  content: '""',
                  position: 'absolute',
                  top: 0,
                  left: 0,
                  right: 0,
                  height: '4px',
                  background: 'linear-gradient(90deg, #1e3a8a 0%, #3b82f6 50%, #1e40af 100%)',
                }
              }}
            >
              {/* Form Header */}
              <Box sx={{ textAlign: 'center', mb: 4 }}>
                <Typography 
                  component="h1" 
                  variant="h3" 
                  gutterBottom 
                  sx={{ 
                    fontWeight: 700,
                    color: 'text.primary',
                    mb: 1,
                    letterSpacing: '-0.5px',
                  }}
                >
                  Bonjour !
                </Typography>

                <Typography 
                  variant="h6" 
                  color="text.secondary"
                  sx={{ fontWeight: 500, opacity: 0.8 }}
                >
                  Connectez-vous pour commencer
                </Typography>
              </Box>

              {/* Error Alert */}
              {error && (
                <Fade in timeout={300}>
                  <Alert 
                    severity="error" 
                    icon={<SecurityIcon />}
                    sx={{ 
                      width: '100%', 
                      mb: 3,
                      borderRadius: 2,
                      border: '1px solid #fecaca',
                      background: 'linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%)',
                      '& .MuiAlert-icon': {
                        color: 'error.main',
                      }
                    }}
                  >
                    <Typography variant="body2" sx={{ fontWeight: 500 }}>
                      {error}
                    </Typography>
                  </Alert>
                </Fade>
              )}

              {/* Login Form */}
              <Box component="form" onSubmit={handleSubmit} sx={{ width: '100%' }}>
                <TextField
                  margin="normal"
                  required
                  fullWidth
                  id="email"
                  label="Adresse email"
                  name="email"
                  autoComplete="email"
                  autoFocus
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  InputProps={{
                    startAdornment: (
                      <InputAdornment position="start">
                        <EmailIcon sx={{ color: 'primary.main' }} />
                      </InputAdornment>
                    ),
                  }}
                  sx={{
                    mb: 3,
                    '& .MuiOutlinedInput-root': {
                      borderRadius: 2,
                      background: 'rgba(248, 250, 252, 0.8)',
                      '&:hover': {
                        background: 'rgba(248, 250, 252, 1)',
                      },
                      '&:hover .MuiOutlinedInput-notchedOutline': {
                        borderColor: 'primary.main',
                        borderWidth: '2px',
                      },
                      '&.Mui-focused': {
                        background: 'rgba(248, 250, 252, 1)',
                      },
                      '&.Mui-focused .MuiOutlinedInput-notchedOutline': {
                        borderColor: 'primary.main',
                        borderWidth: '2px',
                      },
                    },
                    '& .MuiInputLabel-root': {
                      fontWeight: 500,
                    },
                  }}
                />

                <TextField
                  margin="normal"
                  required
                  fullWidth
                  name="password"
                  label="Mot de passe"
                  type={showPassword ? 'text' : 'password'}
                  id="password"
                  autoComplete="current-password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  InputProps={{
                    startAdornment: (
                      <InputAdornment position="start">
                        <LockIcon sx={{ color: 'primary.main' }} />
                      </InputAdornment>
                    ),
                    endAdornment: (
                      <InputAdornment position="end">
                        <IconButton
                          aria-label="toggle password visibility"
                          onClick={handleTogglePasswordVisibility}
                          edge="end"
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
                          {showPassword ? <VisibilityOffIcon /> : <VisibilityIcon />}
                        </IconButton>
                      </InputAdornment>
                    ),
                  }}
                  sx={{
                    mb: 4,
                    '& .MuiOutlinedInput-root': {
                      borderRadius: 2,
                      background: 'rgba(248, 250, 252, 0.8)',
                      '&:hover': {
                        background: 'rgba(248, 250, 252, 1)',
                      },
                      '&:hover .MuiOutlinedInput-notchedOutline': {
                        borderColor: 'primary.main',
                        borderWidth: '2px',
                      },
                      '&.Mui-focused': {
                        background: 'rgba(248, 250, 252, 1)',
                      },
                      '&.Mui-focused .MuiOutlinedInput-notchedOutline': {
                        borderColor: 'primary.main',
                        borderWidth: '2px',
                      },
                    },
                    '& .MuiInputLabel-root': {
                      fontWeight: 500,
                    },
                  }}
                />

                <Button
                  type="submit"
                  fullWidth
                  variant="contained"
                  disabled={loading}
                  sx={{
                    py: 2.5,
                    borderRadius: 2,
                    background: 'linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%)',
                    boxShadow: '0 8px 16px rgba(30, 58, 138, 0.3)',
                    fontSize: '1.1rem',
                    fontWeight: 600,
                    textTransform: 'none',
                    letterSpacing: '0.5px',
                    border: '1px solid rgba(255, 255, 255, 0.1)',
                    '&:hover': {
                      background: 'linear-gradient(135deg, #1e40af 0%, #2563eb 100%)',
                      transform: 'translateY(-2px)',
                      boxShadow: '0 12px 24px rgba(30, 58, 138, 0.4)',
                    },
                    '&:disabled': {
                      background: 'linear-gradient(135deg, #94a3b8 0%, #cbd5e1 100%)',
                      transform: 'none',
                      boxShadow: 'none',
                    },
                    transition: 'all 0.3s ease-in-out',
                  }}
                >
                  {loading ? (
                    <CircularProgress size={24} color="inherit" />
                  ) : (
                    'Se connecter'
                  )}
                </Button>
              </Box>

              {/* Footer Links */}
              <Box sx={{ mt: 4, pt: 3, textAlign: 'center' }}>
                <Divider sx={{ mb: 3, opacity: 0.3 }} />
                <Typography 
                  variant="body2" 
                  color="text.secondary" 
                  sx={{ 
                    fontWeight: 500,
                    cursor: 'pointer',
                    '&:hover': {
                      color: 'primary.main',
                    },
                    transition: 'color 0.2s ease-in-out',
                  }}
                >
                  Mot de passe oublié ?
                </Typography>
              </Box>
            </Paper>
          </Slide>
        </Container>
      </Box>
    </Box>
  );
};

export default Login;
