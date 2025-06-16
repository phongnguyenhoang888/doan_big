<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Danh sách sản phẩm</title>
  <style>
    .product-card {
      border: 1px solid #ccc;
      padding: 12px;
      margin-bottom: 15px;
      max-width: 400px;
      border-radius: 6px;
    }
    .product-name {
      font-weight: 600;
      font-size: 1.2rem;
      margin-bottom: 6px;
    }
    .product-images img {
      max-width: 80px;
      margin-right: 8px;
      border-radius: 4px;
    }
  </style>
</head>
<body>
  <h1>Danh sách sản phẩm</h1>
  <div id="product-list">Đang tải dữ liệu...</div>

  <script>
    // Hàm escape HTML đơn giản
    function escapeHtml(text) {
      const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
      };
      return text.replace(/[&<>"']/g, m => map[m]);
    }

    // Hàm tạo phần tử HTML sản phẩm
    function createProductCard(product) {
      const card = document.createElement('div');
      card.className = 'product-card';

      const name = document.createElement('div');
      name.className = 'product-name';
      name.textContent = product.name || 'Chưa có tên';

      // Xử lý ảnh
      let images = [];
      try {
        images = JSON.parse(product.hinhanh);
      } catch (e) {
        images = [];
      }
      const imagesDiv = document.createElement('div');
      imagesDiv.className = 'product-images';
      images.forEach(src => {
        const img = document.createElement('img');
        img.src = 'images/' + src;
        img.alt = product.name || 'Ảnh sản phẩm';
        imagesDiv.appendChild(img);
      });

      card.appendChild(name);
      card.appendChild(imagesDiv);

      return card;
    }

    // Gọi API và hiển thị
    fetch('http://localhost/php_laravel/public/api/user/cart_product/product')
      .then(response => {
        if (!response.ok) throw new Error('Lỗi mạng: ' + response.status);
        return response.json();
      })
      .then(data => {
        const container = document.getElementById('product-list');
        container.innerHTML = '';

        const products = data.product || [];

        if (products.length === 0) {
          container.textContent = 'Không có sản phẩm nào.';
          return;
        }

        products.forEach(product => {
          const card = createProductCard(product);
          container.appendChild(card);
        });
      })
      .catch(error => {
        const container = document.getElementById('product-list');
        container.textContent = 'Lỗi khi tải dữ liệu: ' + error.message;
        console.error(error);
      });
  </script>
</body>
</html>
