# 🏭 Ateliers CSV Upload Integration

## **Overview**
This document describes the complete integration of CSV upload functionality for Ateliers (Workshops) in both the backend and frontend of the maintenance management system.

## **🔧 Backend Implementation**

### **1. AtelierController Updates**
- **File**: `backend/app/Http/Controllers/Api/AtelierController.php`
- **New Method**: `uploadExcel()` - Handles both CSV and Excel file uploads
- **Private Methods**:
  - `processCSVFile()` - Processes CSV files directly
  - `processExcelFile()` - Provides guidance for Excel files
  - `mapCapacite()` - Converts capacity text to numeric values

### **2. CSV Processing Features**
- **File Validation**: Accepts `.csv`, `.xlsx`, `.xls` files up to 10MB
- **Column Mapping**: Maps CSV columns to database fields:
  - Column 0: `CODE_AT` (Code atelier)
  - Column 1: `DESC_AT` (Description atelier)
  - Column 2: `CODE_ZONE` (Code zone)
  - Column 3: `RESPONSABLE` (Responsable)
  - Column 4: `CAPACITE` (Capacité)
  - Column 5: `OBSERVATIONS` (Observations)

### **3. Data Validation**
- **Required Fields**: Code atelier, Description, Code zone
- **Zone Existence Check**: Verifies that referenced zones exist in the database
- **Duplicate Handling**: Updates existing ateliers or creates new ones
- **Capacity Mapping**: Converts text like "1000 T/jour" to numeric 1000

### **4. API Route**
- **Endpoint**: `POST /api/maintenance/ateliers/upload-excel`
- **File**: `backend/routes/maintenance_api.php`
- **Controller**: `AtelierController@uploadExcel`

## **🎯 Frontend Implementation**

### **1. Ateliers.tsx Updates**
- **File**: `client/src/pages/Ateliers/Ateliers.tsx`
- **New Features**:
  - Upload button in header
  - Upload dialog with file selection
  - Progress indicators and status messages
  - File type and size validation

### **2. Upload Dialog Features**
- **File Type Support**: `.csv`, `.xlsx`, `.xls`
- **User Guidance**: Instructions for converting Excel to CSV
- **Warning**: Reminds users that zones must exist before upload
- **Format Instructions**: Clear CSV column requirements

### **3. API Service Integration**
- **File**: `client/src/services/api.ts`
- **New Method**: `AtelierService.uploadAteliers(file: File)`
- **Error Handling**: Comprehensive error messages and status updates

## **📊 CSV File Format**

### **Sample CSV Structure**
```csv
Code atelier,Description atelier,Code zone,Responsable,Capacité,Observations
AT001,Atelier Chaudière Principal,ACDI,Ahmed Alami,1000,Atelier principal pour traitement acide
AT002,Atelier Chaudière Secondaire,ACDI,Ahmed Alami,500,Atelier de secours
```

### **Column Requirements**
1. **Code atelier** (Required): Unique identifier for the workshop
2. **Description atelier** (Required): Human-readable workshop name
3. **Code zone** (Required): Must reference an existing zone
4. **Responsable** (Optional): Person in charge of the workshop
5. **Capacité** (Required): Numeric capacity value
6. **Observations** (Optional): Additional notes or information

## **🚀 Usage Instructions**

### **1. Prepare Your Data**
- Ensure all zones referenced in your CSV exist in the system
- Use the provided `sample_ateliers.csv` as a template
- Save Excel files as CSV UTF-8 format

### **2. Upload Process**
1. Click the "Upload CSV" button in the Ateliers page
2. Select your CSV file (max 10MB)
3. The system will validate and process your data
4. Check the results message for import/update counts

### **3. Data Validation**
- The system checks zone existence before import
- Duplicate ateliers are updated, new ones are created
- Invalid rows are logged with specific error messages

## **🔒 Security & Validation**

### **File Security**
- **Size Limit**: 10MB maximum file size
- **File Types**: Only `.csv`, `.xlsx`, `.xls` allowed
- **Content Validation**: Server-side validation of all data

### **Data Integrity**
- **Zone References**: Ensures all zone codes exist
- **Required Fields**: Validates mandatory data presence
- **Transaction Safety**: Uses database transactions for rollback on errors

## **📝 Sample Data**

### **85 Pre-configured Ateliers**
The system includes a comprehensive `sample_ateliers.csv` file with:
- **Production Ateliers**: Acid processing, base concentration, final concentrate
- **Maintenance Ateliers**: Mechanical, electrical, instrumentation, hydraulic, pneumatic
- **Quality Control**: 5 specialized laboratories
- **Storage Areas**: Main storage and 5 sub-storage zones
- **Utilities**: Electrical, hydraulic, pneumatic, heating, air conditioning
- **Security**: Fire safety, access control, surveillance, alarms
- **Administration**: HR, commercial, financial, technical offices
- **Transport**: Driver management, vehicle maintenance, parts storage

### **Zone Integration**
All ateliers are properly linked to the 60 zones created earlier, establishing a complete industrial zone and workshop management system.

## **🔄 Workflow Integration**

### **Complete Data Flow**
1. **Zones First**: Upload zones using the Zones CSV upload
2. **Ateliers Second**: Upload ateliers that reference the zones
3. **Equipment Next**: Future integration for equipment upload
4. **Maintenance Orders**: Complete the maintenance hierarchy

### **Cascade Benefits**
- **Zone Deletion**: Automatically removes associated ateliers
- **Atelier Deletion**: Removes associated equipment and maintenance orders
- **Data Consistency**: Maintains referential integrity across the system

## **🚨 Troubleshooting**

### **Common Issues**
1. **Zone Not Found**: Ensure zones are uploaded before ateliers
2. **File Format**: Convert Excel files to CSV UTF-8
3. **File Size**: Keep files under 10MB
4. **Column Order**: Follow the exact CSV column sequence

### **Error Messages**
- **Validation Errors**: Check required fields and data format
- **Zone Errors**: Verify zone codes exist in the system
- **Upload Errors**: Check file format and server connectivity

## **🔮 Future Enhancements**

### **Planned Features**
- **Excel Direct Processing**: Full Excel file support with proper PHP extensions
- **Bulk Operations**: Mass update and delete capabilities
- **Data Export**: Download ateliers data in various formats
- **Advanced Validation**: Business rule validation and data quality checks

### **Integration Points**
- **Equipment Upload**: Link equipment to ateliers
- **Employee Assignment**: Assign employees to workshops
- **Maintenance Scheduling**: Automated maintenance planning
- **Performance Analytics**: Workshop efficiency metrics

---

**Status**: ✅ **FULLY IMPLEMENTED**  
**Last Updated**: Current Date  
**Version**: 1.0  
**Compatibility**: Laravel 10+, React 18+, Material-UI 5+
