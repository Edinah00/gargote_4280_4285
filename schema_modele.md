# Modèle de données : gargote

users(**id**, email, password_hash, full_name, role, is_active, created_at, updated_at)

password_resets(**id**, #user_id, token_hash, expires_at, used_at)

customers(**id**, name, phone, email, address, created_at, updated_at, deleted_at)

categories(**id**, name)

products(**id**, #category_id, name, price, is_available, created_at, updated_at, deleted_at)

orders(**id**, #customer_id, #user_id, status, total, ordered_at, updated_at, deleted_at)

order_lines(**id**, #order_id, #product_id, quantity, unit_price)

audit_logs(**id**, #user_id, action, table_name, record_id, details, created_at)