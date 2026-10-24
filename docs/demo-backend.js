/*
 * Browser-side stand-in for the Laravel backend, used only by the static GitHub Pages demo.
 * It answers the AJAX calls the shop pages make (product lists, categories and the cart)
 * from the product data below and keeps the cart in the visitor's localStorage.
 * Generated into docs/demo-backend.js by scripts/build_static.py.
 */
(function () {
  var BASE = "/siteweb-ecommerce";
  var PRODUCTS = [{"id": 1, "image": "1.jpg", "name": "Demo product 1", "description": "Demo product used to try the shop.", "price": 24.9, "category_id": 2, "product_list": "Popular Product"}, {"id": 2, "image": "2.jpg", "name": "Demo product 2", "description": "Demo product used to try the shop.", "price": 29.9, "category_id": 3, "product_list": "Best Seller"}, {"id": 3, "image": "3.jpg", "name": "Demo product 3", "description": "Demo product used to try the shop.", "price": 34.9, "category_id": 1, "product_list": "Popular Product"}, {"id": 4, "image": "4.jpg", "name": "Demo product 4", "description": "Demo product used to try the shop.", "price": 39.9, "category_id": 2, "product_list": "Best Seller"}, {"id": 5, "image": "5.jpg", "name": "Demo product 5", "description": "Demo product used to try the shop.", "price": 44.9, "category_id": 3, "product_list": "Popular Product"}, {"id": 6, "image": "6.jpg", "name": "Demo product 6", "description": "Demo product used to try the shop.", "price": 49.9, "category_id": 1, "product_list": "Best Seller"}, {"id": 7, "image": "7.jpg", "name": "Demo product 7", "description": "Demo product used to try the shop.", "price": 54.9, "category_id": 2, "product_list": "Popular Product"}, {"id": 8, "image": "8.jpg", "name": "Demo product 8", "description": "Demo product used to try the shop.", "price": 59.9, "category_id": 3, "product_list": "Best Seller"}];
  var KEY = "siteweb-demo-cart";

  function readCart() {
    try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; }
  }
  function saveCart(items) {
    try { localStorage.setItem(KEY, JSON.stringify(items)); } catch (e) { /* storage unavailable */ }
  }
  function totalQuantity(items) {
    return items.reduce(function (sum, i) { return sum + Number(i.quantity); }, 0);
  }

  // Returns a function that produces the JSON answer, or null when the URL is not handled here.
  // Matching has no side effects: handlers only run when the request is actually sent.
  function route(url) {
    var path = String(url).replace(/^https?:\/\/[^/]+/, "").split("?")[0];
    var m;

    if (/^\/shop\/?$/.test(path)) return function () { return { products: PRODUCTS }; };
    if (/^\/index\/?$/.test(path)) {
      return function () {
        return { products: PRODUCTS.filter(function (p) { return p.product_list === "Popular Product"; }) };
      };
    }
    if (/^\/cart\/?$/.test(path)) return function () { return { products: readCart() }; };

    if ((m = path.match(/(?:^|\/)get-products-by-category\/(\d+)$/))) {
      return function () {
        return { products: PRODUCTS.filter(function (p) { return p.category_id === Number(m[1]); }) };
      };
    }
    if ((m = path.match(/(?:^|\/)insert-Poduct\/(\d+)$/))) {
      return function () {
        var id = Number(m[1]);
        var product = PRODUCTS.filter(function (p) { return p.id === id; })[0];
        var cart = readCart();
        var existing = cart.filter(function (i) { return i.product_id === id; })[0];
        if (product && existing) {
          existing.quantity = Number(existing.quantity) + 1;
        } else if (product) {
          cart.push({
            id: product.id, product_id: product.id, name: product.name, prix: product.price,
            quantity: 1, image: BASE + "/storage/images/product/" + product.image
          });
        }
        saveCart(cart);
        return { products: product || null };
      };
    }
    if ((m = path.match(/(?:^|\/)inc-quantity\/(\d+)$/))) {
      return function () {
        var items = readCart();
        items.forEach(function (i) { if (i.id === Number(m[1])) i.quantity = Number(i.quantity) + 1; });
        saveCart(items);
        return { success: true, message: "Product quantity updated successfully" };
      };
    }
    if ((m = path.match(/(?:^|\/)remove-product\/(\d+)$/))) {
      return function () {
        saveCart(readCart().filter(function (i) { return i.id !== Number(m[1]); }));
        return { products: null };
      };
    }
    return null;
  }

  var RealXHR = window.XMLHttpRequest;

  function FakeXHR() {
    this.readyState = 0; this.status = 0; this.statusText = ""; this.responseText = "";
    this.response = ""; this.responseType = ""; this.onload = null; this.onerror = null;
    this.onreadystatechange = null; this.onabort = null; this.ontimeout = null;
  }
  FakeXHR.prototype.open = function (method, url) { this._handler = route(url); };
  FakeXHR.prototype.setRequestHeader = function () {};
  FakeXHR.prototype.overrideMimeType = function () {};
  FakeXHR.prototype.getAllResponseHeaders = function () { return "content-type: application/json\r\n"; };
  FakeXHR.prototype.getResponseHeader = function (name) {
    return String(name).toLowerCase() === "content-type" ? "application/json" : null;
  };
  FakeXHR.prototype.abort = function () {};
  FakeXHR.prototype.send = function () {
    var self = this;
    setTimeout(function () {
      var body = self._handler ? self._handler() : null;
      self.status = 200; self.statusText = "OK"; self.readyState = 4;
      self.responseText = JSON.stringify(body); self.response = self.responseText;
      if (typeof self.onreadystatechange === "function") self.onreadystatechange();
      if (typeof self.onload === "function") self.onload();
    }, 0);
  };

  window.XMLHttpRequest = function () {
    var real = new RealXHR();
    var fake = new FakeXHR();
    var open = real.open;
    // Decide per request: demo-backed URLs are answered locally, everything else goes to the network.
    var proxy = {
      open: function (method, url) {
        proxy._mock = route(url) !== null && (method || "GET").toUpperCase() === "GET";
        proxy._target = proxy._mock ? fake : real;
        proxy._wire();
        return proxy._target.open.apply(proxy._target, arguments);
      },
      _wire: function () {
        ["onload", "onerror", "onabort", "ontimeout", "onreadystatechange"].forEach(function (h) {
          proxy._target[h] = function () { return proxy[h] && proxy[h].apply(proxy, arguments); };
        });
      }
    };
    ["send", "abort", "setRequestHeader", "getAllResponseHeaders", "getResponseHeader", "overrideMimeType"].forEach(function (m) {
      proxy[m] = function () { return proxy._target[m].apply(proxy._target, arguments); };
    });
    ["readyState", "status", "statusText", "responseText", "response", "responseURL", "responseXML"].forEach(function (p) {
      Object.defineProperty(proxy, p, { get: function () { return proxy._target ? proxy._target[p] : undefined; } });
    });
    ["responseType", "timeout", "withCredentials"].forEach(function (p) {
      Object.defineProperty(proxy, p, {
        get: function () { return proxy._target ? proxy._target[p] : ""; },
        set: function (v) { try { (proxy._target || real)[p] = v; } catch (e) { /* ignore */ } }
      });
    });
    proxy._target = real;
    return proxy;
  };

  document.addEventListener("DOMContentLoaded", function () {
    var count = totalQuantity(readCart());
    Array.prototype.forEach.call(document.querySelectorAll(".cart-quantity"), function (el) {
      el.textContent = String(count);
    });
  });
})();
