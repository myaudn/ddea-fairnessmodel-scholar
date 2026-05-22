import sys
from pathlib import Path
from joblib import load
import warnings

warnings.filterwarnings("ignore")

base_dir = Path(__file__).resolve().parent
model_path = base_dir / 'scholarship_model.joblib'

model = load(model_path)

features = [float(x) for x in sys.argv[1:]]

prediction = model.predict([features])

if prediction[0] == 1:
    print("Recommendation Result: Eligible")
else:
    print("Recommendation Result: Not Eligible")