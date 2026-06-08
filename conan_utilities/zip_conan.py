import shutil
from pathlib import Path

# ✅ Step 1: Define the actual project folder to zip
source_dir = Path("C:/xampp739/htdocs/conan")  # your full project folder

# ✅ Step 2: Set output zip path (you can change this to Downloads, etc.)
output_zip = Path("C:/xampp739/htdocs/conan_updated.zip")

# ✅ Step 3: Create zip
shutil.make_archive(str(output_zip).replace(".zip", ""), "zip", root_dir=source_dir)

print(f"✅ Project zipped successfully: {output_zip}")
