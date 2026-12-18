CREATE TABLE IF NOT EXISTS menu_items (
  id BIGSERIAL PRIMARY KEY,
  name TEXT NOT NULL UNIQUE,
  description TEXT NOT NULL DEFAULT '',
  price INTEGER NOT NULL CHECK (price >= 0),
  category TEXT NOT NULL,
  tag TEXT NOT NULL DEFAULT '',
  image_url TEXT NOT NULL DEFAULT '',
  is_available BOOLEAN NOT NULL DEFAULT TRUE,
  sort_order INTEGER NOT NULL DEFAULT 0,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
INSERT INTO menu_items (name, description, price, category, tag, image_url, sort_order) VALUES
('Orange Splash','Jeruk segar dengan rasa citrus yang cerah dan ringan.',20000,'Jus Segar','Favorit','',1),
('Mango Sunshine','Mangga matang diblender segar dengan rasa tropis manis.',24000,'Jus Segar','Manis tropis','',2),
('Watermelon Cooler','Semangka segar dengan rasa ringan untuk jeda siang.',20000,'Jus Segar','Dingin segar','',3),
('Tropical Meow','Perpaduan mangga, jeruk, dan nanas dalam satu gelas.',28000,'Mix Buah','Signature','',4),
('Pink Purr','Semangka dan stroberi dengan warna ceria dan rasa lembut.',27000,'Mix Buah','Warna ceria','',5),
('Green Kitty','Apel dan jeruk nipis untuk rasa segar dengan sentuhan asam.',26000,'Mix Buah','Fresh pick','',6)
ON CONFLICT (name) DO NOTHING;
