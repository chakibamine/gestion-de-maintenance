import React, { useState } from 'react';
import {
  Box,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  TablePagination,
  Paper,
  Chip,
  IconButton,
  Tooltip,
  TextField,
  InputAdornment,
  Typography,
  LinearProgress,
  Alert,
  Fade,
  Grow,
  useTheme
} from '@mui/material';
import {
  Search as SearchIcon,
  FilterList as FilterIcon,
  Sort as SortIcon,
  Visibility as ViewIcon,
  Edit as EditIcon,
  Delete as DeleteIcon,
  Download as DownloadIcon,
  Upload as UploadIcon
} from '@mui/icons-material';

interface Column {
  id: string;
  label: string;
  minWidth?: number;
  align?: 'left' | 'right' | 'center';
  format?: (value: any) => React.ReactNode;
  sortable?: boolean;
  filterable?: boolean;
}

interface DataTableProps {
  columns: Column[];
  data: any[];
  loading?: boolean;
  error?: string;
  title?: string;
  subtitle?: string;
  searchable?: boolean;
  filterable?: boolean;
  sortable?: boolean;
  pagination?: boolean;
  rowsPerPageOptions?: number[];
  actions?: {
    view?: boolean;
    edit?: boolean;
    delete?: boolean;
    download?: boolean;
    upload?: boolean;
    custom?: Array<{
      icon: React.ReactNode;
      label: string;
      onClick: (row: any) => void;
      color?: string;
    }>;
  };
  onView?: (row: any) => void;
  onEdit?: (row: any) => void;
  onDelete?: (row: any) => void;
  onDownload?: (row: any) => void;
  onUpload?: () => void;
  onRefresh?: () => void;
  refreshing?: boolean;
  emptyMessage?: string;
  searchPlaceholder?: string;
  showToolbar?: boolean;
  toolbarActions?: React.ReactNode;
}

const DataTable: React.FC<DataTableProps> = ({
  columns,
  data,
  loading = false,
  error,
  title,
  subtitle,
  searchable = true,
  filterable = true,
  sortable = true,
  pagination = true,
  rowsPerPageOptions = [10, 25, 50, 100],
  actions = {},
  onView,
  onEdit,
  onDelete,
  onDownload,
  onUpload,
  onRefresh,
  refreshing = false,
  emptyMessage = "Aucune donnée disponible",
  searchPlaceholder = "Rechercher...",
  showToolbar = true,
  toolbarActions
}) => {
  const theme = useTheme();
  const [page, setPage] = useState(0);
  const [rowsPerPage, setRowsPerPage] = useState(rowsPerPageOptions[0] || 10);
  const [searchTerm, setSearchTerm] = useState('');
  const [sortColumn, setSortColumn] = useState<string | null>(null);
  const [sortDirection, setSortDirection] = useState<'asc' | 'desc'>('asc');

  // Filter and search data
  const filteredData = data.filter(row => {
    if (!searchTerm) return true;
    
    return Object.values(row).some(value => 
      String(value).toLowerCase().includes(searchTerm.toLowerCase())
    );
  });

  // Sort data
  const sortedData = [...filteredData].sort((a, b) => {
    if (!sortColumn) return 0;
    
    const aValue = a[sortColumn];
    const bValue = b[sortColumn];
    
    if (aValue < bValue) return sortDirection === 'asc' ? -1 : 1;
    if (aValue > bValue) return sortDirection === 'asc' ? 1 : -1;
    return 0;
  });

  // Paginate data
  const paginatedData = pagination 
    ? sortedData.slice(page * rowsPerPage, page * rowsPerPage + rowsPerPage)
    : sortedData;

  const handleSort = (columnId: string) => {
    if (sortColumn === columnId) {
      setSortDirection(sortDirection === 'asc' ? 'desc' : 'asc');
    } else {
      setSortColumn(columnId);
      setSortDirection('asc');
    }
  };

  const handleChangePage = (event: unknown, newPage: number) => {
    setPage(newPage);
  };

  const handleChangeRowsPerPage = (event: React.ChangeEvent<HTMLInputElement>) => {
    setRowsPerPage(parseInt(event.target.value, 10));
    setPage(0);
  };

  const handleSearch = (event: React.ChangeEvent<HTMLInputElement>) => {
    setSearchTerm(event.target.value);
    setPage(0);
  };

  const getStatusColor = (status: string) => {
    switch (status?.toLowerCase()) {
      case 'actif':
      case 'terminé':
      case 'success':
        return 'success';
      case 'en cours':
      case 'warning':
        return 'warning';
      case 'inactif':
      case 'error':
        return 'error';
      case 'en attente':
      case 'info':
        return 'info';
      default:
        return 'default';
    }
  };

  const renderCellValue = (row: any, column: Column) => {
    const value = row[column.id];
    
    if (column.format) {
      return column.format(value);
    }

    // Auto-format common field types
    if (column.id.toLowerCase().includes('status') || column.id.toLowerCase().includes('statut')) {
      return (
        <Chip
          label={value || 'N/A'}
          size="small"
          color={getStatusColor(value) as any}
          sx={{ fontWeight: 600, minWidth: 80 }}
        />
      );
    }

    if (column.id.toLowerCase().includes('date')) {
      return value ? new Date(value).toLocaleDateString() : 'N/A';
    }

    if (column.id.toLowerCase().includes('prix') || column.id.toLowerCase().includes('cout') || column.id.toLowerCase().includes('cost')) {
      return value ? `${value}€` : 'N/A';
    }

    return value || 'N/A';
  };

  if (error) {
    return (
      <Alert severity="error" sx={{ mb: 2 }}>
        {error}
      </Alert>
    );
  }

  return (
    <Paper
      elevation={0}
      sx={{
        borderRadius: 3,
        border: '1px solid #e2e8f0',
        overflow: 'hidden',
        background: 'rgba(255, 255, 255, 0.8)',
        backdropFilter: 'blur(10px)',
      }}
    >
      {/* Toolbar */}
      {showToolbar && (
        <Box
          sx={{
            p: 3,
            borderBottom: '1px solid #e2e8f0',
            background: 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)',
          }}
        >
          <Box sx={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', mb: 2 }}>
            <Box>
              {title && (
                <Typography variant="h5" sx={{ fontWeight: 700, mb: 0.5 }}>
                  {title}
                </Typography>
              )}
              {subtitle && (
                <Typography variant="body2" color="text.secondary">
                  {subtitle}
                </Typography>
              )}
            </Box>
            
            <Box sx={{ display: 'flex', alignItems: 'center', gap: 1 }}>
              {toolbarActions}
              
              {onRefresh && (
                <Tooltip title="Actualiser" TransitionComponent={Fade}>
                  <IconButton
                    onClick={onRefresh}
                    disabled={refreshing}
                    sx={{
                      background: 'rgba(0, 0, 0, 0.04)',
                      '&:hover': {
                        background: 'rgba(0, 0, 0, 0.08)',
                        transform: 'scale(1.05)',
                      },
                      transition: 'all 0.2s ease-in-out',
                    }}
                  >
                    <SearchIcon />
                  </IconButton>
                </Tooltip>
              )}
            </Box>
          </Box>

          {/* Search and Filters */}
          <Box sx={{ display: 'flex', alignItems: 'center', gap: 2, flexWrap: 'wrap' }}>
            {searchable && (
              <TextField
                placeholder={searchPlaceholder}
                value={searchTerm}
                onChange={handleSearch}
                size="small"
                InputProps={{
                  startAdornment: (
                    <InputAdornment position="start">
                      <SearchIcon sx={{ color: 'text.secondary' }} />
                    </InputAdornment>
                  ),
                }}
                sx={{
                  minWidth: 250,
                  '& .MuiOutlinedInput-root': {
                    borderRadius: 2,
                    background: 'white',
                  },
                }}
              />
            )}

            {filterable && (
              <Tooltip title="Filtres" TransitionComponent={Fade}>
                <IconButton
                  sx={{
                    background: 'rgba(0, 0, 0, 0.04)',
                    '&:hover': {
                      background: 'rgba(0, 0, 0, 0.08)',
                    },
                  }}
                >
                  <FilterIcon />
                </IconButton>
              </Tooltip>
            )}

            {onUpload && (
              <Tooltip title="Importer" TransitionComponent={Fade}>
                <IconButton
                  onClick={onUpload}
                  sx={{
                    background: 'rgba(0, 0, 0, 0.04)',
                    '&:hover': {
                      background: 'rgba(0, 0, 0, 0.08)',
                    },
                  }}
                >
                  <UploadIcon />
                </IconButton>
              </Tooltip>
            )}
          </Box>
        </Box>
      )}

      {/* Loading Bar */}
      {loading && (
        <LinearProgress
          sx={{
            height: 3,
            background: 'rgba(37, 99, 235, 0.1)',
            '& .MuiLinearProgress-bar': {
              background: 'linear-gradient(90deg, #2563eb 0%, #7c3aed 100%)',
            },
          }}
        />
      )}

      {/* Table */}
      <TableContainer sx={{ maxHeight: 600 }}>
        <Table stickyHeader>
          <TableHead>
            <TableRow>
              {columns.map((column) => (
                <TableCell
                  key={column.id}
                  align={column.align || 'left'}
                  style={{ minWidth: column.minWidth }}
                  sx={{
                    background: '#f8fafc',
                    fontWeight: 700,
                    color: 'text.primary',
                    borderBottom: '2px solid #e2e8f0',
                    cursor: column.sortable ? 'pointer' : 'default',
                    '&:hover': column.sortable ? {
                      background: '#f1f5f9',
                    } : {},
                    transition: 'background 0.2s ease-in-out',
                  }}
                  onClick={() => column.sortable && handleSort(column.id)}
                >
                  <Box sx={{ display: 'flex', alignItems: 'center', gap: 1 }}>
                    {column.label}
                    {column.sortable && (
                      <SortIcon
                        sx={{
                          fontSize: 16,
                          color: sortColumn === column.id ? 'primary.main' : 'text.secondary',
                          transform: sortColumn === column.id && sortDirection === 'desc' ? 'rotate(180deg)' : 'none',
                          transition: 'all 0.2s ease-in-out',
                        }}
                      />
                    )}
                  </Box>
                </TableCell>
              ))}
              
              {/* Actions Column */}
              {(actions.view || actions.edit || actions.delete || actions.download || actions.custom) && (
                <TableCell
                  align="center"
                  sx={{
                    background: '#f8fafc',
                    fontWeight: 700,
                    color: 'text.primary',
                    borderBottom: '2px solid #e2e8f0',
                    minWidth: 120,
                  }}
                >
                  Actions
                </TableCell>
              )}
            </TableRow>
          </TableHead>
          
          <TableBody>
            {paginatedData.length === 0 ? (
              <TableRow>
                <TableCell colSpan={columns.length + (actions.view || actions.edit || actions.delete || actions.download || actions.custom ? 1 : 0)}>
                  <Box
                    sx={{
                      py: 8,
                      textAlign: 'center',
                      color: 'text.secondary',
                    }}
                  >
                    <Typography variant="h6" sx={{ mb: 1 }}>
                      {emptyMessage}
                    </Typography>
                    {searchTerm && (
                      <Typography variant="body2">
                        Aucun résultat trouvé pour "{searchTerm}"
                      </Typography>
                    )}
                  </Box>
                </TableCell>
              </TableRow>
            ) : (
              paginatedData.map((row, index) => (
                <Grow in timeout={100 * index} key={row.id || index}>
                  <TableRow
                    hover
                    sx={{
                      '&:hover': {
                        background: 'rgba(37, 99, 235, 0.02)',
                      },
                      transition: 'background 0.2s ease-in-out',
                    }}
                  >
                    {columns.map((column) => (
                      <TableCell
                        key={column.id}
                        align={column.align || 'left'}
                        sx={{
                          borderBottom: '1px solid #e2e8f0',
                          py: 2,
                        }}
                      >
                        {renderCellValue(row, column)}
                      </TableCell>
                    ))}
                    
                    {/* Actions */}
                    {(actions.view || actions.edit || actions.delete || actions.download || actions.custom) && (
                      <TableCell
                        align="center"
                        sx={{
                          borderBottom: '1px solid #e2e8f0',
                          py: 1,
                        }}
                      >
                        <Box sx={{ display: 'flex', alignItems: 'center', justifyContent: 'center', gap: 0.5 }}>
                          {actions.view && onView && (
                            <Tooltip title="Voir" TransitionComponent={Fade}>
                              <IconButton
                                size="small"
                                onClick={() => onView(row)}
                                sx={{
                                  color: 'info.main',
                                  '&:hover': {
                                    background: 'rgba(6, 182, 212, 0.1)',
                                    transform: 'scale(1.1)',
                                  },
                                  transition: 'all 0.2s ease-in-out',
                                }}
                              >
                                <ViewIcon fontSize="small" />
                              </IconButton>
                            </Tooltip>
                          )}
                          
                          {actions.edit && onEdit && (
                            <Tooltip title="Modifier" TransitionComponent={Fade}>
                              <IconButton
                                size="small"
                                onClick={() => onEdit(row)}
                                sx={{
                                  color: 'warning.main',
                                  '&:hover': {
                                    background: 'rgba(245, 158, 11, 0.1)',
                                    transform: 'scale(1.1)',
                                  },
                                  transition: 'all 0.2s ease-in-out',
                                }}
                              >
                                <EditIcon fontSize="small" />
                              </IconButton>
                            </Tooltip>
                          )}
                          
                          {actions.delete && onDelete && (
                            <Tooltip title="Supprimer" TransitionComponent={Fade}>
                              <IconButton
                                size="small"
                                onClick={() => onDelete(row)}
                                sx={{
                                  color: 'error.main',
                                  '&:hover': {
                                    background: 'rgba(239, 68, 68, 0.1)',
                                    transform: 'scale(1.1)',
                                  },
                                  transition: 'all 0.2s ease-in-out',
                                }}
                              >
                                <DeleteIcon fontSize="small" />
                              </IconButton>
                            </Tooltip>
                          )}
                          
                          {actions.download && onDownload && (
                            <Tooltip title="Télécharger" TransitionComponent={Fade}>
                              <IconButton
                                size="small"
                                onClick={() => onDownload(row)}
                                sx={{
                                  color: 'success.main',
                                  '&:hover': {
                                    background: 'rgba(16, 185, 129, 0.1)',
                                    transform: 'scale(1.1)',
                                  },
                                  transition: 'all 0.2s ease-in-out',
                                }}
                              >
                                <DownloadIcon fontSize="small" />
                              </IconButton>
                            </Tooltip>
                          )}
                          
                          {actions.custom?.map((action, actionIndex) => (
                            <Tooltip key={actionIndex} title={action.label} TransitionComponent={Fade}>
                              <IconButton
                                size="small"
                                onClick={() => action.onClick(row)}
                                sx={{
                                  color: action.color || 'primary.main',
                                  '&:hover': {
                                    background: `${action.color || 'primary.main'}15`,
                                    transform: 'scale(1.1)',
                                  },
                                  transition: 'all 0.2s ease-in-out',
                                }}
                              >
                                {action.icon}
                              </IconButton>
                            </Tooltip>
                          ))}
                        </Box>
                      </TableCell>
                    )}
                  </TableRow>
                </Grow>
              ))
            )}
          </TableBody>
        </Table>
      </TableContainer>

      {/* Pagination */}
      {pagination && (
        <TablePagination
          rowsPerPageOptions={rowsPerPageOptions}
          component="div"
          count={filteredData.length}
          rowsPerPage={rowsPerPage}
          page={page}
          onPageChange={handleChangePage}
          onRowsPerPageChange={handleChangeRowsPerPage}
          labelRowsPerPage="Lignes par page:"
          labelDisplayedRows={({ from, to, count }) => `${from}-${to} sur ${count}`}
          sx={{
            borderTop: '1px solid #e2e8f0',
            background: '#f8fafc',
            '& .MuiTablePagination-selectLabel, & .MuiTablePagination-displayedRows': {
              fontWeight: 600,
            },
          }}
        />
      )}
    </Paper>
  );
};

export default DataTable;
