import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/network/api_client.dart';
import '../../../core/constants/api_constants.dart';
import '../../kategori/providers/kategori_provider.dart';
import '../providers/barang_provider.dart';

class FormBarangScreen extends ConsumerStatefulWidget {
  const FormBarangScreen({Key? key}) : super(key: key);

  @override
  ConsumerState<FormBarangScreen> createState() => _FormBarangScreenState();
}

class _FormBarangScreenState extends ConsumerState<FormBarangScreen> {
  final _formKey = GlobalKey<FormState>();
  final _namaController = TextEditingController();
  final _hargaBeliController = TextEditingController();
  final _hargaJualController = TextEditingController();
  final _satuanController = TextEditingController();
  final _stokController = TextEditingController(text: '0');
  final _deskripsiController = TextEditingController();
  int? _selectedKategori;
  bool _isLoading = false;

  @override
  void dispose() {
    _namaController.dispose();
    _hargaBeliController.dispose();
    _hargaJualController.dispose();
    _satuanController.dispose();
    _stokController.dispose();
    _deskripsiController.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;
    if (_selectedKategori == null) {
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Pilih kategori terlebih dahulu')));
      return;
    }

    setState(() => _isLoading = true);
    try {
      await ApiClient.instance.post(ApiConstants.barang, data: {
        'nama_barang': _namaController.text,
        'harga_beli': int.parse(_hargaBeliController.text),
        'harga_jual': int.parse(_hargaJualController.text),
        'kategori_id': _selectedKategori,
        'satuan': _satuanController.text,
        'stok': int.parse(_stokController.text),
        'deskripsi': _deskripsiController.text,
      });
      
      ref.read(barangProvider.notifier).fetchBarang(); // Refresh list
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Barang berhasil ditambahkan')));
        Navigator.of(context).pop();
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Gagal menyimpan: $e')));
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final kategoriAsync = ref.watch(kategoriProvider);

    return Scaffold(
      appBar: AppBar(title: const Text('Tambah Barang')),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(16),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              TextFormField(
                controller: _namaController,
                decoration: const InputDecoration(labelText: 'Nama Barang'),
                validator: (v) => v!.isEmpty ? 'Wajib diisi' : null,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _hargaBeliController,
                decoration: const InputDecoration(labelText: 'Harga Beli/Modal (Rp)'),
                keyboardType: TextInputType.number,
                validator: (v) => v!.isEmpty ? 'Wajib diisi' : null,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _hargaJualController,
                decoration: const InputDecoration(labelText: 'Harga Jual (Rp)'),
                keyboardType: TextInputType.number,
                validator: (v) {
                  if (v!.isEmpty) return 'Wajib diisi';
                  final beli = int.tryParse(_hargaBeliController.text) ?? 0;
                  final jual = int.tryParse(v) ?? 0;
                  if (jual < beli) return 'Harga jual harus >= Harga Beli';
                  return null;
                },
              ),
              const SizedBox(height: 16),
              kategoriAsync.when(
                data: (kategoris) {
                  return DropdownButtonFormField<int>(
                    value: _selectedKategori,
                    decoration: const InputDecoration(labelText: 'Kategori'),
                    items: kategoris.map((k) => DropdownMenuItem(value: k.id, child: Text(k.namaKategori))).toList(),
                    onChanged: (val) => setState(() => _selectedKategori = val),
                  );
                },
                loading: () => const Center(child: CircularProgressIndicator()),
                error: (e, s) => Text('Gagal memuat kategori: $e'),
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _satuanController,
                decoration: const InputDecoration(labelText: 'Satuan (Misal: pcs)'),
                validator: (v) => v!.isEmpty ? 'Wajib diisi' : null,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _stokController,
                decoration: const InputDecoration(labelText: 'Stok Awal'),
                keyboardType: TextInputType.number,
                validator: (v) => v!.isEmpty ? 'Wajib diisi' : null,
              ),
              const SizedBox(height: 16),
              TextFormField(
                controller: _deskripsiController,
                decoration: const InputDecoration(labelText: 'Deskripsi (Opsional)'),
                maxLines: 3,
              ),
              const SizedBox(height: 32),
              ElevatedButton(
                onPressed: _isLoading ? null : _submit,
                child: _isLoading ? const CircularProgressIndicator() : const Text('Simpan Barang'),
              )
            ],
          ),
        ),
      ),
    );
  }
}
