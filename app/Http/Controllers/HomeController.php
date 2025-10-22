<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class HomeController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        return view('home.index', compact('totalProducts', 'totalUsers'));
    }

    public function addProduct()
    {
        return view('forms.product-form');
    }

    public function manageUsers()
    {
        $users = User::paginate(5);
        return view('home.users', compact('users'));
    }

    public function Userform()
    {
        return view('forms.user-form');
    }
    public function productDetails($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $products = Product::findOrFail($id);
        return view('home.product-detail', compact('products', 'encryptedId'));
    }



    public function store(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'user_type' => 'required|string|in:Admin,User',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'active' => 'required|boolean',
        ]);

        // Encrypt password
        $validated['password'] = bcrypt($validated['password']);

        // Handle profile image upload (store in 'user' folder relative to project root)
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('user', $imageName); // relative folder
            $validated['profile_image'] = 'user/' . $imageName; // store path in DB
        }

        // Create user
        User::create($validated);

        return redirect()->route('users')->with('success', '✅ User added successfully.');
    }


    public function destroy($encryptedId)
    {
        $id = decrypt($encryptedId);
        $user = User::findOrFail($id);

        // Delete profile image from public/profiles if exists
        if ($user->profile_image && file_exists(public_path($user->profile_image))) {
            unlink(public_path($user->profile_image));
        }

        // Delete the user record
        $user->delete();

        return redirect('/users')->with('success', "✅ User '{$user->name}' deleted successfully!");
    }





    public function destroyProduct($id)
    {
        try {
            $product = Product::findOrFail($id);

            // Delete image from public/products if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // Delete product record
            $product->delete();

            // Handle both AJAX/JSON and normal redirects
            if (request()->expectsJson()) {
                return response()->json(['success' => true]);
            }

            return redirect('/products')->with('success', '✅ Product deleted successfully.');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'error' => $e->getMessage()]);
            }

            return redirect('/products')->with('error', '❌ Failed to delete product.');
        }
    }



    public function edit($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId); // Decrypt ID
        $user = User::findOrFail($id);
        return view('forms.edit-user', compact('user', 'encryptedId'));
    }

    public function update(Request $request, $encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $user = User::findOrFail($id);

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'user_type' => 'required|string|in:Admin,User',
            'active' => 'required|boolean',
            'profile_image' => 'nullable|image|max:2048',
        ]);

        // Update basic fields
        $user->name = $request->name;
        $user->email = $request->email;
        $user->user_type = $request->user_type;
        $user->active = $request->active;

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Handle new profile image upload (store in 'user' folder relative to project root)
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($user->profile_image && file_exists($user->profile_image)) {
                unlink($user->profile_image);
            }

            // Save new image
            $image = $request->file('profile_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('user', $imageName);

            // Store relative path in DB
            $user->profile_image = 'user/' . $imageName;
        }

        // Save user changes
        $user->save();

        return redirect('/users')->with('success', '✅ User updated successfully!');
    }



    // product store
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|max:255|unique:products,barcode',
            'date' => 'required|date',
            'image' => 'nullable|image|max:2048',
        ]);

        try {
            $imagePath = null;

            // Upload image if provided
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $image->move('product', $imagename); // folder relative to project root
                $imagePath = 'product/' . $imagename; // store path in DB
            }

            // Create product record
            $product = Product::create([
                'name' => $request->name,
                'barcode' => $request->barcode,
                'producted_at' => $request->date,
                'image' => $imagePath,
            ]);

            return redirect('/products')
                ->with('success', "✅ Product '{$product->name}' created successfully!");
        } catch (\Exception $e) {
            return redirect('/products')
                ->with('error', '❌ Failed to create product. Please try again. ' . $e->getMessage());
        }
    }




    public function editProduct($encryptedId)
    {
        $id = Crypt::decryptString($encryptedId); // Decrypt ID
        $product = Product::findOrFail($id);
        return view('forms.product-form-edit', compact('product', 'encryptedId'));
    }

    public function productUpdate(Request $request, $encryptedId)
    {
        $id = Crypt::decryptString($encryptedId);
        $product = Product::findOrFail($id);

        // Validate request
        $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|max:255|unique:products,barcode,' . $product->id,
            'producted_at' => 'required|date',
            'image' => 'nullable|image|max:2048',
        ]);

        // Update basic fields
        $product->name = $request->name;
        $product->barcode = $request->barcode;
        $product->producted_at = $request->producted_at;

        // Handle image upload (store in 'products' folder relative to project root)
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && file_exists($product->image)) {
                unlink($product->image);
            }

            // Save new image
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('product', $imageName);

            // Store relative path in DB
            $product->image = 'product/' . $imageName;
        }

        $product->save();

        return redirect('/products')->with('success', '✅ Product updated successfully!');
    }



    // search users
    public function searchUsers(Request $request)
    {
        $query = $request->input('query');

        $users = User::query()
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->paginate(5)
            ->appends(['query' => $query]); // keeps query param in pagination links

        return view('home.users', compact('users', 'query'));
    }

    // search products
    public function searchProducts(Request $request)
    {
        $query = $request->input('query');
        $products = Product::query()
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('barcode', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->paginate(6)
            ->appends(['query' => $query]); // keeps query param in pagination links

        return view('home.product', compact('products', 'query'));
    }
}
