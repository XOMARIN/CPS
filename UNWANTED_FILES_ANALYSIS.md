# 🗑️ Potentially Unwanted Files Analysis

## 📋 Files to Review for Deletion

### 🔴 **HIGH PRIORITY - Likely Unwanted**

#### **System/OS Files:**
1. **`.DS_Store`** (root directory) - macOS metadata file
2. **`img/.DS_Store`** - macOS metadata file in img folder
   - **Recommendation**: ✅ DELETE (already in .gitignore)

#### **Duplicate Logo:**
3. **`logo.png`** (root directory, 139KB) - Duplicate of `img/logo.png`
   - **Recommendation**: ✅ DELETE (logo should only be in img/ folder)

#### **Unused Text File:**
4. **`count.txt`** - Contains just "0" (2 bytes)
   - **Recommendation**: ⚠️ CHECK - May be used by visitor counter, verify first

#### **CSS Reference File:**
5. **`css/scss-files.txt`** - Just contains "scss files are available in bootstrap folder"
   - **Recommendation**: ✅ DELETE (not needed for production)

---

### 🟡 **MEDIUM PRIORITY - Possibly Unused**

#### **Unused CSS Files (if not referenced):**
6. **`css/forgot.css`** (39KB) - Forgot password styling (no forgot.php exists)
7. **`css/lend.css`** (518 bytes) - Lending related
8. **`css/p2p_lender.css`** (40KB) - P2P lending related
9. **`css/start-project.css`** (39KB) - Project starter template
10. **`css/transaction-history.css`** (40KB) - Transaction history (no such page)
11. **`css/update-profile.css`** (40KB) - Profile update (no such page)
12. **`css/whyus.css`** (40KB) - "Why Us" section (no such page)
13. **`css/mainCo.css`** (8KB) - Variant of main.css
14. **`css/mainSU.css`** (11KB) - Variant of main.css
15. **`css/mainTB.css`** (9KB) - Variant of main.css
16. **`css/utilCo.css`** (86KB) - Variant of util.css
17. **`css/utilSU.css`** (86KB) - Variant of util.css
18. **`css/utilTB.css`** (86KB) - Variant of util.css
19. **`css/stylex.css`** (34KB) - Alternative style file

**Total CSS bloat**: ~500KB of potentially unused styles
- **Recommendation**: ⚠️ CHECK - Verify none are referenced in PHP files

#### **Unused Images (Template/Demo):**
20. **`img/about-img.jpg`** (98KB)
21. **`img/about.png`** (1MB) - Large file!
22. **`img/bg-01.jpg`** (819KB) - Duplicate of hero-bg.jpg
23. **`img/client-1.jpg`** (38KB)
24. **`img/client-2.jpg`** (56KB)
25. **`img/portfolio-1.jpg`** through **`img/portfolio-8.jpg`** (8 files, ~320KB total)
26. **`img/quote_sign_left.png`** (610 bytes)
27. **`img/quote_sign_right.png`** (597 bytes)
28. **`img/right-arrow.png`** (363 bytes)
29. **`img/security.jpeg`** (339KB)
30. **`img/services-bg.jpg`** (324KB)
31. **`img/subscribe-bg.jpg`** (407KB)
32. **`img/team-1.jpg`** through **`img/team-4.jpg`** (4 files, ~225KB total)
33. **`img/hero-bg.jpg`** (819KB) - Not used anymore (gradient background now)
34. **`img/carbgdash.jpg`** (299KB) - Check if used in fee.php/payment.php

**Total image bloat**: ~4.5MB of potentially unused images
- **Recommendation**: ⚠️ CHECK - Most look like template demo files

#### **Unused Logo Files:**
35. **`img/cps.png`** (8KB) - Not currently used (using favicon.png)
36. **`img/logo.png`** (139KB) - Large, check if needed

---

### 🟢 **LOW PRIORITY - Keep (But Review)**

#### **Documentation Files:**
- **`CODE_OF_CONDUCT.md`** - GitHub template (keep if using GitHub)
- **`LICENSE`** - MIT License (keep, updated with your name)
- **`SECURITY_SETUP.md`** - ✅ KEEP (important security guide)
- **`SECURITY_FIX_SUMMARY.md`** - ✅ KEEP (important reference)

#### **GitHub Templates:**
- **`.github/ISSUE_TEMPLATE/bug_report.md`** - Keep if using GitHub Issues
- **`.github/ISSUE_TEMPLATE/feature_request.md`** - Keep if using GitHub Issues

---

## 📊 **Summary Statistics**

### **Definite Deletions:**
- `.DS_Store` files: 2 files (~18KB)
- Duplicate logo: 1 file (139KB)
- Text files: 2 files (~58 bytes)
**Total**: ~157KB

### **Potential Deletions (Need Verification):**
- Unused CSS: ~19 files (~500KB)
- Unused images: ~30 files (~4.5MB)
**Total**: ~5MB

### **Total Potential Space Savings: ~5.2MB**

---

## ✅ **Recommended Action Plan**

### **Phase 1: Safe Deletions (Do Now)**
```bash
# Delete system files
rm .DS_Store
rm img/.DS_Store

# Delete duplicate logo in root
rm logo.png

# Delete CSS reference file
rm css/scss-files.txt
```

### **Phase 2: Verify Then Delete**
1. **Search for CSS references:**
   ```bash
   grep -r "forgot.css\|lend.css\|p2p_lender\|transaction-history\|update-profile\|whyus" *.php
   ```

2. **Search for image references:**
   ```bash
   grep -r "about-img\|portfolio-\|team-\|client-\|hero-bg.jpg" *.php
   ```

3. **Delete if not found in any PHP files**

### **Phase 3: Check count.txt**
- Verify if any PHP file uses `count.txt` for visitor counting
- If not used, delete it

---

## 🎯 **Quick Delete Command (Safe Files Only)**

```bash
cd /Users/anshumanmeriya/Desktop/cpTesting2_

# Delete confirmed unwanted files
rm .DS_Store img/.DS_Store logo.png css/scss-files.txt

# Verify deletion
echo "Deleted unwanted files successfully!"
```

---

## ⚠️ **Before Deleting Anything:**

1. **Create a backup** of the entire project
2. **Test the application** after each deletion phase
3. **Check Git status** to see what's being removed
4. **Verify no broken image links** on the website

---

Would you like me to:
1. Run the verification commands to check which files are actually used?
2. Create a backup before deletion?
3. Delete the confirmed safe files automatically?
