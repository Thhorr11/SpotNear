export const isRequired = (value) => String(value ?? "").trim().length > 0;

export const isNumber = (value) => value !== "" && value !== null && !Number.isNaN(Number(value));

export const validatePlace = (form) => {
  const errors = {};

  if (!isRequired(form.name)) errors.name = "Nama tempat wajib diisi";
  if (!isRequired(form.category_id)) errors.category_id = "Kategori wajib dipilih";
  if (!isRequired(form.address)) errors.address = "Alamat wajib diisi";
  if (!isNumber(form.latitude)) errors.latitude = "Latitude wajib berupa angka";
  if (!isNumber(form.longitude)) errors.longitude = "Longitude wajib berupa angka";

  if (form.rating !== "" && form.rating !== null) {
    const rating = Number(form.rating);
    if (Number.isNaN(rating) || rating < 0 || rating > 5) {
      errors.rating = "Rating harus berada di antara 0 sampai 5";
    }
  }

  return errors;
};
