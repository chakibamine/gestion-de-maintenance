import React from 'react';
import {
  Card,
  CardContent,
  Typography,
  Box,
  Avatar,
  Chip,
  IconButton,
  Tooltip,
  Fade,
  Grow,
  useTheme,
} from '@mui/material';
import {
  TrendingUp as TrendingUpIcon,
  TrendingDown as TrendingDownIcon,
  Remove as RemoveIcon,
  Refresh as RefreshIcon,
  Error as ErrorIcon,
  CheckCircle as CheckCircleIcon,
} from '@mui/icons-material';

// Define valid color keys for the theme palette
type ValidColorKey = 'primary' | 'secondary' | 'success' | 'warning' | 'error' | 'info';

interface InfoCardProps {
  title: string;
  value: string | number;
  subtitle?: string;
  icon?: React.ReactNode;
  color?: ValidColorKey;
  trend?: {
    value: number;
    direction: 'up' | 'down' | 'neutral';
    period?: string;
  };
  badge?: {
    text: string;
    color?: ValidColorKey;
  };
  actions?: React.ReactNode[];
  onClick?: () => void;
  loading?: boolean;
  error?: string;
  variant?: 'default' | 'outlined' | 'elevated';
  size?: 'small' | 'medium' | 'large';
  showTrend?: boolean;
  showIcon?: boolean;
  showBadge?: boolean;
  showActions?: boolean;
  className?: string;
}

const InfoCard: React.FC<InfoCardProps> = ({
  title,
  value,
  subtitle,
  icon,
  color = 'primary',
  trend,
  badge,
  actions = [],
  onClick,
  loading = false,
  error,
  variant = 'default',
  size = 'medium',
  showTrend = true,
  showIcon = true,
  showBadge = true,
  showActions = true,
  className,
}) => {
  const theme = useTheme();

  const getSizeStyles = () => {
    switch (size) {
      case 'small':
        return {
          padding: theme.spacing(2),
          iconSize: 32,
          titleVariant: 'subtitle2' as const,
          valueVariant: 'h6' as const,
          subtitleVariant: 'caption' as const,
        };
      case 'large':
        return {
          padding: theme.spacing(4),
          iconSize: 64,
          titleVariant: 'h6' as const,
          valueVariant: 'h3' as const,
          subtitleVariant: 'body1' as const,
        };
      default:
        return {
          padding: theme.spacing(3),
          iconSize: 48,
          titleVariant: 'subtitle1' as const,
          valueVariant: 'h4' as const,
          subtitleVariant: 'body2' as const,
        };
    }
  };

  const getVariantStyles = () => {
    const colorPalette = theme.palette[color];
    
    switch (variant) {
      case 'outlined':
        return {
          border: `2px solid ${colorPalette.main}30`,
          boxShadow: 'none',
        };
      case 'elevated':
        return {
          border: 'none',
          boxShadow: `0 8px 32px ${colorPalette.main}20`,
        };
      default:
        return {
          boxShadow: 'none',
          border: `2px solid ${colorPalette.main}30`,
        };
    }
  };

  const getTrendIcon = () => {
    if (!trend) return null;
    
    switch (trend.direction) {
      case 'up':
        return <TrendingUpIcon color="success" />;
      case 'down':
        return <TrendingDownIcon color="error" />;
      default:
        return <RemoveIcon color="action" />;
    }
  };

  const getTrendColor = () => {
    if (!trend) return 'text.secondary';
    
    switch (trend.direction) {
      case 'up':
        return 'success.main';
      case 'down':
        return 'error.main';
      default:
        return 'text.secondary';
    }
  };

  const sizeStyles = getSizeStyles();
  const variantStyles = getVariantStyles();

  if (error) {
    return (
      <Card
        className={className}
        sx={{
          height: '100%',
          background: 'linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)',
          border: '2px solid #fca5a5',
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center',
          minHeight: 200,
        }}
      >
        <Box textAlign="center">
          <ErrorIcon color="error" sx={{ fontSize: 48, mb: 2 }} />
          <Typography variant="h6" color="error" gutterBottom>
            Erreur
          </Typography>
          <Typography variant="body2" color="error.dark">
            {error}
          </Typography>
        </Box>
      </Card>
    );
  }

  return (
    <Card
      className={className}
      onClick={onClick}
      sx={{
        height: '100%',
        cursor: onClick ? 'pointer' : 'default',
        position: 'relative',
        overflow: 'hidden',
        background: `linear-gradient(135deg, ${theme.palette[color].main}08 0%, ${theme.palette[color].light}15 100%)`,
        border: variantStyles.border,
        boxShadow: variantStyles.boxShadow,
        borderRadius: 3,
        transition: 'all 0.3s ease-in-out',
        '&:hover': {
          transform: onClick ? 'translateY(-4px)' : 'none',
          boxShadow: onClick ? `0 12px 40px ${theme.palette[color].main}25` : variantStyles.boxShadow,
        },
      }}
    >
      {/* Background Pattern */}
      <Box
        sx={{
          position: 'absolute',
          top: -60,
          right: -60,
          width: 120,
          height: 120,
          background: `radial-gradient(circle, ${theme.palette[color].main}10 0%, transparent 70%)`,
          zIndex: 1,
          opacity: 0.6,
        }}
      />

      <CardContent sx={{ p: sizeStyles.padding, position: 'relative', zIndex: 2 }}>
        {/* Header */}
        <Box display="flex" alignItems="center" justifyContent="space-between" mb={2}>
          <Box display="flex" alignItems="center" gap={1}>
            {showIcon && icon && (
              <Avatar
                sx={{
                  width: sizeStyles.iconSize,
                  height: sizeStyles.iconSize,
                  borderRadius: '50%',
                  background: `linear-gradient(135deg, ${theme.palette[color].main} 0%, ${theme.palette[color].light} 100%)`,
                  display: 'flex',
                  alignItems: 'center',
                  justifyContent: 'center',
                  color: 'white',
                  boxShadow: `0 8px 16px ${theme.palette[color].main}40`,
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
            
            <Box>
              <Typography
                variant={sizeStyles.titleVariant}
                color="text.secondary"
                sx={{ fontWeight: 500, mb: 0.5 }}
              >
                {title}
              </Typography>
              
              {showBadge && badge && (
                <Chip
                  label={badge.text}
                  size="small"
                  sx={{
                    backgroundColor: theme.palette[badge.color || color].main,
                    color: 'white',
                    fontSize: '0.75rem',
                    height: 20,
                  }}
                />
              )}
            </Box>
          </Box>

          {showActions && actions.length > 0 && (
            <Box display="flex" gap={0.5}>
              {actions.map((action, index) => (
                <Fade key={index} in timeout={300 + index * 100}>
                  <Box>{action}</Box>
                </Fade>
              ))}
            </Box>
          )}
        </Box>

        {/* Main Value */}
        <Grow in timeout={500}>
          <Typography
            variant={sizeStyles.valueVariant}
            sx={{
              fontWeight: 700,
              color: theme.palette[color].main,
              mb: 1,
              textAlign: 'center',
            }}
          >
            {value}
          </Typography>
        </Grow>

        {/* Subtitle */}
        {subtitle && (
          <Typography
            variant={sizeStyles.subtitleVariant}
            color="text.secondary"
            sx={{ textAlign: 'center', mb: 2 }}
          >
            {subtitle}
          </Typography>
        )}

        {/* Trend */}
        {showTrend && trend && (
          <Box display="flex" alignItems="center" justifyContent="center" gap={1}>
            {getTrendIcon()}
            <Typography
              variant="body2"
              color={getTrendColor()}
              sx={{ fontWeight: 600 }}
            >
              {trend.value > 0 ? '+' : ''}{trend.value}%
            </Typography>
            {trend.period && (
              <Typography variant="caption" color="text.secondary">
                {trend.period}
              </Typography>
            )}
          </Box>
        )}
      </CardContent>

      {/* Loading Overlay */}
      {loading && (
        <Box
          sx={{
            position: 'absolute',
            top: 0,
            left: 0,
            right: 0,
            bottom: 0,
            background: 'rgba(255, 255, 255, 0.8)',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            zIndex: 3,
          }}
        >
          <Box
            sx={{
              width: 40,
              height: 40,
              borderRadius: '50%',
              border: `3px solid ${theme.palette[color].main}20`,
              borderTop: `3px solid ${theme.palette[color].main}`,
              animation: 'spin 1s linear infinite',
            }}
          />
        </Box>
      )}

      {/* Refresh Button */}
      {onClick && (
        <Tooltip title="Cliquer pour plus de détails">
          <IconButton
            size="small"
            sx={{
              position: 'absolute',
              top: 8,
              right: 8,
              opacity: 0,
              transition: 'opacity 0.2s ease-in-out',
              '&:hover': {
                backgroundColor: `${theme.palette[color].main}15`,
              },
            }}
            className="refresh-button"
          >
            <RefreshIcon fontSize="small" />
          </IconButton>
        </Tooltip>
      )}


    </Card>
  );
};

export default InfoCard;
