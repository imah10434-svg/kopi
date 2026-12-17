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
('Kopi Susu Senja','Espresso, susu segar, gula aren buatan sendiri.',24000,'Kopi Susu','Favorit','https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85',1),
('Americano','Espresso pilihan dengan karakter bersih dan berani.',20000,'Kopi Hitam','Klasik','https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=85',2),
('Butterscotch Latte','Latte lembut dengan sentuhan manis butterscotch.',28000,'Kopi Susu','Baru','https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?auto=format&fit=crop&w=900&q=85',3),
('Manual Brew','Seduhan manual biji single origin pilihan hari ini.',26000,'Manual Brew','Single origin','https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=85',4),
('Mocha Rumah','Paduan espresso, cokelat pekat, dan susu hangat.',27000,'Kopi Susu','Manis pas','https://images.unsplash.com/photo-1577590835286-1cdd24c08fd5?auto=format&fit=crop&w=900&q=85',5),
('Cold Brew','Diseduh dingin selama 18 jam, halus dan menyegarkan.',25000,'Kopi Hitam','Dingin','https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?auto=format&fit=crop&w=900&q=85',6)
ON CONFLICT (name) DO NOTHING;
