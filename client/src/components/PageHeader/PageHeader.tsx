import React from 'react';
import {
  Box,
  Typography,
  Button,
  IconButton,
  Tooltip,
  Avatar,
  Chip,
  useTheme,
  Fade,
  Grow,
  Slide,
} from '@mui/material';
import {
  Refresh as RefreshIcon,
  Help as HelpIcon,
  Settings as SettingsIcon,
  Info as InfoIcon,
} from '@mui/icons-material';

// Define valid color keys for the theme palette
type ValidColorKey = 'primary' | 'secondary' | 'success' | 'warning' | 'error' | 'info';

interface PageHeaderProps {
  title: string;
  subtitle?: string;
  icon?: React.ReactNode;
  color?: ValidColorKey;
  actions?: React.ReactNode[];
  onRefresh?: () => void;
  refreshing?: boolean;
  showStats?: boolean;
  stats?: Array<{
    label: string;
    value: string | number;
    color: ValidColorKey;
  }>;
  badge?: {
    text: string;
    color?: ValidColorKey;
  };
}

const PageHeader: React.FC<PageHeaderProps> = ({
  title,
  subtitle,
  icon,
  color = 'primary',
  actions = [],
  onRefresh,
  refreshing = false,
  showStats = false,
  stats = [],
  badge,
}) => {
  const theme = useTheme();

  const getColorPalette = (colorKey: ValidColorKey) => {
    return theme.palette[colorKey];
  };

  return (
    <Box sx={{ mb: 4 }}>
      {/* Main Header */}
      <Box display="flex" alignItems="center" justifyContent="space-between" mb={2}>
        <Box display="flex" alignItems="center" gap={3}>
          {/* Icon */}
          {icon && (
            <Avatar
              sx={{
                width: 64,
                height: 64,
                borderRadius: '50%',
                background: `linear-gradient(135deg, ${getColorPalette(color).main} 0%, ${getColorPalette(color).light} 100%)`,
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                color: 'white',
                boxShadow: `0 8px 24px ${getColorPalette(color).main}40`,
                position: 'relative',
                overflow: 'hidden',
                '&::before': {
                  content: '""',
                  position: 'absolute',
                  top: 0,
                  left: 0,
                  right: 0,
                  bottom: 0,
                  background: 'linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%)',
                  animation: 'shimmer 2s infinite',
                },
              }}
            >
              {icon}
            </Avatar>
          )}

          {/* Title and Subtitle */}
          <Box>
            <Box display="flex" alignItems="center" gap={2} mb={1}>
              <Typography
                variant="h3"
                sx={{
                  fontWeight: 800,
                  background: `linear-gradient(135deg, ${getColorPalette(color).main} 0%, ${getColorPalette(color).light} 100%)`,
                  backgroundClip: 'text',
                  WebkitBackgroundClip: 'text',
                  WebkitTextFillColor: 'transparent',
                  lineHeight: 1.2,
                }}
              >
                {title}
              </Typography>

              {badge && (
                <Chip
                  label={badge.text}
                  size="small"
                  sx={{
                    backgroundColor: getColorPalette(badge.color || color).main,
                    color: 'white',
                    fontSize: '0.75rem',
                    height: 24,
                    fontWeight: 600,
                  }}
                />
              )}
            </Box>

            {subtitle && (
              <Typography
                variant="h6"
                color="text.secondary"
                sx={{ fontWeight: 500, lineHeight: 1.4 }}
              >
                {subtitle}
              </Typography>
            )}
          </Box>
        </Box>

        {/* Actions */}
        <Box display="flex" alignItems="center" gap={1}>
          {onRefresh && (
            <Tooltip title="Actualiser" TransitionComponent={Fade}>
              <IconButton
                onClick={onRefresh}
                disabled={refreshing}
                sx={{
                  color: 'text.secondary',
                  '&:hover': { color: 'primary.main' },
                  '&:disabled': { opacity: 0.5 },
                }}
              >
                <RefreshIcon />
              </IconButton>
            </Tooltip>
          )}

          <Tooltip title="Aide" TransitionComponent={Fade}>
            <IconButton
              sx={{
                color: 'text.secondary',
                '&:hover': { color: 'primary.main' },
              }}
            >
              <HelpIcon />
            </IconButton>
          </Tooltip>

          <Tooltip title="Paramètres" TransitionComponent={Fade}>
            <IconButton
              sx={{
                color: 'text.secondary',
                '&:hover': { color: 'primary.main' },
              }}
            >
              <SettingsIcon />
            </IconButton>
          </Tooltip>

          {actions.map((action, index) => (
            <Grow key={index} in timeout={300 + index * 100}>
              <Box>{action}</Box>
            </Grow>
          ))}
        </Box>
      </Box>

      {/* Stats Row */}
      {showStats && stats.length > 0 && (
        <Slide direction="up" in timeout={500}>
          <Box
            display="flex"
            gap={3}
            sx={{
              p: 2,
              background: 'rgba(0,0,0,0.02)',
              borderRadius: 2,
              border: '1px solid rgba(0,0,0,0.08)',
            }}
          >
            {stats.map((stat, index) => (
              <Grow key={stat.label} in timeout={600 + index * 100}>
                <Box display="flex" alignItems="center" gap={1}>
                  <Avatar
                    sx={{
                      width: 24,
                      height: 24,
                      background: `linear-gradient(135deg, ${getColorPalette(stat.color).main} 0%, ${getColorPalette(stat.color).light} 100%)`,
                      color: 'white',
                      fontSize: '0.75rem',
                      fontWeight: 600,
                    }}
                  >
                    <InfoIcon fontSize="small" />
                  </Avatar>
                  <Box>
                    <Typography variant="caption" color="text.secondary" display="block">
                      {stat.label}
                    </Typography>
                    <Typography variant="body2" fontWeight={600}>
                      {stat.value}
                    </Typography>
                  </Box>
                </Box>
              </Grow>
            ))}
          </Box>
        </Slide>
      )}

      {/* Decorative Divider */}
      <Box
        sx={{
          height: 2,
          background: `linear-gradient(90deg, ${getColorPalette(color).main} 0%, ${getColorPalette(color).light} 100%)`,
          borderRadius: 1,
          opacity: 0.3,
        }}
      />
    </Box>
  );
};

export default PageHeader;
