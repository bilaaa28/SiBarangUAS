import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:skeletonizer/skeletonizer.dart';
import '../providers/barang_provider.dart';
import 'form_barang_screen.dart';
import 'form_edit_barang_screen.dart';

class BarangScreen extends ConsumerWidget {
  const BarangScreen({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final barangAsync = ref.watch(barangProvider);

    return Scaffold(
      body: barangAsync.when(
        data: (barangs) {
          if (barangs.isEmpty) {
            return const Center(child: Text('Belum ada data barang'));
          }
          return RefreshIndicator(
            onRefresh: () => ref.read(barangProvider.notifier).fetchBarang(),
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: barangs.length,
              itemBuilder: (context, index) {
                final b = barangs[index];
                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    leading: CircleAvatar(
                      backgroundColor: b.stokRendah ? Colors.red.shade100 : Colors.blue.shade100,
                      child: Icon(
                        Icons.inventory_2,
                        color: b.stokRendah ? Colors.red : Colors.blue,
                      ),
                    ),
                    title: Row(
                      children: [
                        Expanded(child: Text(b.namaBarang, style: const TextStyle(fontWeight: FontWeight.bold))),
                        if (b.stokRendah)
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 2),
                            decoration: BoxDecoration(
                              color: Colors.red,
                              borderRadius: BorderRadius.circular(4),
                            ),
                            child: const Text('Stok Menipis', style: TextStyle(color: Colors.white, fontSize: 10)),
                          ),
                      ],
                    ),
                    subtitle: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(b.kodeBarang),
                        Text('Stok: ${b.stok} ${b.satuan} | Harga: Rp${b.hargaJual}'),
                      ],
                    ),
                    trailing: const Icon(Icons.chevron_right),
                    onTap: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(builder: (context) => FormEditBarangScreen(barang: b)),
                      );
                    },
                  ),
                );
              },
            ),
          );
        },
        loading: () {
          return Skeletonizer(
            enabled: true,
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: 7, // fake loading items
              itemBuilder: (context, index) {
                return Card(
                  margin: const EdgeInsets.only(bottom: 12),
                  child: ListTile(
                    leading: const CircleAvatar(),
                    title: const Text('Loading Title Placeholder'),
                    subtitle: const Text('Loading Subtitle Placeholder\nLine 2'),
                    trailing: const Icon(Icons.chevron_right),
                  ),
                );
              },
            ),
          );
        },
        error: (err, stack) => Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Text('Gagal memuat: $err'),
              ElevatedButton(
                onPressed: () => ref.read(barangProvider.notifier).fetchBarang(),
                child: const Text('Coba Lagi'),
              )
            ],
          ),
        ),
      ),
      floatingActionButton: FloatingActionButton(
        onPressed: () {
          Navigator.push(
            context,
            MaterialPageRoute(builder: (context) => const FormBarangScreen()),
          );
        },
        child: const Icon(Icons.add),
      ),
    );
  }
}
